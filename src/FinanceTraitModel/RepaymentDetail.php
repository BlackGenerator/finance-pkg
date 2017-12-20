<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * $this->date: 2017/12/1
 * Time: 17:03
 */

namespace Finance\FinanceTraitModel;

use Finance\Util\Repayment;
use Illuminate\Support\Facades\DB;

trait RepaymentDetail
{
    /**
     * @param Request $request
     * @return mixed
     * 开始收费
     */
    public function startCharging(){
        $data = $this->input;
        if($this->order_mod[$this->order_field_order_type] !== '等额本息'){
            //等本等息、先息后本
            //未结清利息 == 应还利息 - 实还利息
            $res = $this->checkout($data);
            $interest  = $res[0]['should_interest'] - $data[$this->input_interest];                                                          //未结清利息
        }else{
            //等额本息计算
            //未结清利息 == 应还利息 - 实还利息
            $result = $this->order_mod[$this->order_field_order_amount] * $this->order_mod[$this->order_field_order_interest] /100;     //应还利息
            $interest = sprintf('%.2f', $result) - $data[$this->input_interest];                                                       //未结清利息
        }
        //向详情表生成一条记录
        $this->accountModel[$this->account_order_id] = $data[$this->input_order_id];                       //订单id
        $this->accountModel[$this->account_residual_principal] = 0;                                         //剩余总本金
        $this->accountModel[$this->account_residual_interest] = $interest;                                  //剩余总利息
        $this->accountModel[$this->account_residual_contract] = 0;                                          //剩余违约金
        $this->accountModel[$this->account_residual_overdue] = 0;                                           //剩余逾期费
        $this->accountModel[$this->account_status] = '1';                                                    //当期还款状态
        $this->accountModel[$this->account_current_nper] = '0';                                             //当前期数
        $this->accountModel[$this->account_next_time] = $this->date->getNextAddMonth($this->order_mod[$this->order_field_order_date],1); //下期还款时间
        $this->accountModel[$this->account_create_user]  = $this->user_id;                                  //操作人
        $this->accountModel[$this->account_create_date]   = time();                                         //操作时间
        DB::beginTransaction();
        $daccount_res = $this->accountModel->save();
        //向流水表添加各种费用记录
        //判断利息费用是否大于0，是就向流水表添加一条记录
        if($data[$this->input_interest] > 0) {
            $detail_res[1] = $this->detailInterest();
        }
        //判断手续费费用是否大于0，是就向流水表添加一条记录
        if($data[$this->input_commissionFee] > 0) {
            $detail_res[2] = $this->detailCommissionFee();
        }
        //判断下户费费用是否大于0，是就向流水表添加一条记录
        if($data[$this->input_scareFee] > 0) {
            $detail_res[3] = $this->detailScareFee();
        }
        //判断ETC押金费用是否大于0，是就向流水表添加一条记录
        if($data[$this->input_ETCDeposit] > 0) {
            $detail_res[4] = $this->detailETCDeposit();
        }
        //判断违章押金费用是否大于0，是就向流水表添加一条记录
        if($data[$this->input_violationDeposit] > 0) {
            $detail_res[5] = $this->detailViolationDeposit();
        }
        //判断停车费用是否大于0，是就向流水表添加一条记录
        if($data[$this->input_parkingFee] > 0) {
            $detail_res[6] = $this->detailParkingFee();
        }
        //判断其他费用是否大于0，是就向流水表添加一条记录
        if($data[$this->input_rest] > 0){
            $detail_res[7] = $this->detailRest();
        }
        $detail_res[0] = isset($detail_res[0]) ? $detail_res[0] : true;
        $detail_res[1] = isset($detail_res[1]) ? $detail_res[1] : true;
        $detail_res[2] = isset($detail_res[2]) ? $detail_res[2] : true;
        $detail_res[3] = isset($detail_res[3]) ? $detail_res[3] : true;
        $detail_res[4] = isset($detail_res[4]) ? $detail_res[4] : true;
        $detail_res[5] = isset($detail_res[5]) ? $detail_res[5] : true;
        $detail_res[6] = isset($detail_res[6]) ? $detail_res[6] : true;
        $detail_res[7] = isset($detail_res[7]) ? $detail_res[7] : true;
        if($detail_res[1] === true && $detail_res[2] === true &&$detail_res[3] === true && $detail_res[4] === true && $detail_res[5] === true && $detail_res[6]
            === true && $detail_res[7] === true && $daccount_res === true){
            DB::commit();
            return '还款成功';
        }
        DB::rollback();
        return '还款失败';
    }


    /**
     * @param Request $request
     * @return mixed
     * 正常还款
     */
    public function normal()
    {
        $data = $this->input;
        $res = $this->checkout($data);
        DB::beginTransaction();
        if($this->order_mod[$this->order_field_order_type] !== '先息后本'){
            $detail_res[0] = $this->detailPrincipal();
        }
        //判断当前用户订单是否续贷，如果续贷此时不为0则续贷
        if($this->account_mod[$this->account_continue_num] != '0') {
            //根据续贷的次数num和订单order_id找出符合条件的续贷订单
            $continue_id = $this->continueModel->where("$this->continue_field_order_id", $data[$this->input_order_id])->max("$this->continue_field_id");
            $continue_res = $this->continueModel->findOrFail($continue_id);
            $periods = $continue_res[$this->continue_field_continue_periods];
        }else{
            //订单order表的期数
            $periods = $this->order_mod[$this->order_field_order_periods];
        }
        //判断你是否是最后一期
        if ( $periods == $this->account_mod[$this->account_current_nper] +1) {
                $account_res = $this->lastNper();                            //最后一期，更新详情表记录
        } else {
            $interest = $this->surplusTotal($res,$data);                    //计算未结清利息
            $detail_res[1] = $this->detailInterest();                        //不是最后一期，向流水表生成一条利息费用记录
            $account_res = $this->repayment($interest);                      //不是第一期和最后一期，更新详情表记录
        }
        $detail_res[0] = isset($detail_res[0]) ? $detail_res[0] : true;
        $detail_res[1] = isset($detail_res[1]) ? $detail_res[1] : true;
        if ($detail_res[0] === true && $detail_res[1] === true && $account_res === true) {
            DB::commit();
            return '还款成功';
        }
        DB::rollback();
        return '还款失败';
    }


    /**
     * @param Request $request
     * @return mixed
     * 逾期还款
     */
    public function overdue()
    {
        $data = $this->input;
        $res = $this->checkout($data);
        DB::beginTransaction();
        $detail_res[0] = $this->detailOverdue();
        if ($this->order_mod[$this->order_field_order_type] !== '先息后本') {
            $detail_res[1] = $this->detailPrincipal();
        }
        //判断当前用户订单是否续贷，如果续贷此时不为0则续贷
        if($this->account_mod[$this->account_continue_num] != '0') {
            //根据续贷的次数num和订单order_id找出符合条件的续贷订单
            $continue_id = $this->continueModel->where("$this->continue_field_order_id", $data[$this->input_order_id])->max("$this->continue_field_id");
            $continue_res = $this->continueModel->findOrFail($continue_id);
            $periods = $continue_res[$this->continue_field_continue_periods];
        }else{
            //订单order表的期数
            $periods = $this->order_mod[$this->order_field_order_periods];
        }
        //判断你是否是最后一期
        if ( $periods == $this->account_mod[$this->account_current_nper] +1) {
            $account_res = $this->lastNper();                                   //最后一期，更新详情表记录
        } else {
            $interest = $this->surplusTotal($res,$data);                        //计算未结清利息
            $detail_res[2] = $this->detailInterest();                            //不是最后一期，向流水表生成一条利息费用记录
            $account_res = $this->repayment($interest);                          //不是第一期和最后一期，更新详情表记录
        }
        $detail_res[1] = isset($detail_res[1]) ? $detail_res[1] : true;
        $detail_res[2] = isset($detail_res[2]) ? $detail_res[2] : true;
        if ($detail_res[0] === true && $detail_res[1] === true && $detail_res[2] === true && $account_res === true) {
            DB::commit();
            return '还款成功';
        }
        DB::rollback();
        return '还款失败';
        }

    /**
     * @param Request $request
     * @return mixed
     * 当前期数违约
     */
    public function currentAdvance()
    {

    }

    /**
     * @param Request $request
     * @return mixed
     * 一次结清、强制结清
     */
    public function forceSettle()
    {
        $data = $this->input;
        DB::beginTransaction();
        $detail_res[0] = $this->detailPrincipal();               //向流水表生成一条还款本金费用记录
        $detail_res[1] = $this->detailInterest();                //向流水表生成一条利息费用记录
        //判断是否存在逾期,存在则向流水表生成一条续期费用记录
        if (isset($data[$this->input_overdue]) && $data[$this->input_overdue] > 0) {
            $detail_res[2] = $this->detailOverdue();
        }
        $detail_res[3] = $this->detailRenege();
        $detail_res[2] = isset($detail_res[2]) ? $detail_res[2] : true;
        $account_res = $this->lastNper();
        if ($detail_res[0] === true && $detail_res[1] === true && $detail_res[2] === true && $detail_res[3] === true  && $account_res === true) {
            DB::commit();
            return '还款成功';
        }
        DB::rollback();
        return '还款失败';
    }

    /**
     * @param Request $request
     * @return mixed
     * 结清再贷
     */
    public function settleAgain()
    {
        $data = $this->input;
        //判断是否存在逾期,存在则向流水表生成一条逾期费用记录
        if (isset($data[$this->input_overdue]) && $data[$this->input_overdue] > 0) {
            $detail_res[0] = $this->detailOverdue();
        }
        //判断是否存在还款本金费用,存在则向流水表生成一条还款本金费用记录
        if (isset($data[$this->input_principal]) && $data[$this->input_principal] > 0) {
            $detail_res[1] = $this->detailPrincipal();
        }
        //判断是否存在利息费用,存在则向流水表生成一条利息费用记录
        if (isset($data[$this->input_interest]) && $data[$this->input_interest] > 0) {
            $detail_res[2] = $this->detailInterest();
        }
        //判断是否存在违约,存在则向流水表生成一条违约费用记录
        if (isset($data[$this->input_renege]) && $data[$this->input_renege] > 0) {
            $detail_res[3] = $this->detailRenege();
        }
        $detail_res[0] = isset($detail_res[0]) ? $detail_res[0] : true;
        $detail_res[1] = isset($detail_res[1]) ? $detail_res[1] : true;
        $detail_res[2] = isset($detail_res[2]) ? $detail_res[2] : true;
        $detail_res[3] = isset($detail_res[3]) ? $detail_res[3] : true;
        $account_res = $this->lastNper();
        if ($detail_res[0] === true && $detail_res[1] === true && $detail_res[2] === true && $detail_res[3] === true && $account_res === true) {
            DB::commit();
            return '还款成功';
        }
        DB::rollback();
        return '还款失败';
    }

    /**
     * @param Request $request
     * @return mixed
     * 续贷
     */
    public function continue()
    {
        $data = $this->input;
        if($this->order_mod[$this->order_field_order_type] == '先息后本'){
            $count = $this->account_mod[$this->account_continue_num];
            if($count < 3){
                //判断当前用户订单是否续贷，如果续贷此时不为0则续贷
                if($this->account_mod[$this->account_continue_num] != '0') {
                    //根据续贷的次数num和订单order_id找出符合条件的续贷订单
                    $continue_id = $this->continueModel->where("$this->continue_field_order_id", $data[$this->input_order_id])->max("$this->continue_field_id");
                    $continue_res = $this->continueModel->findOrFail($continue_id);
                    $periods = $continue_res[$this->continue_field_continue_periods];
                }else{
                    //订单order表的期数
                    $periods = $this->order_mod[$this->order_field_order_periods];
                }
                //判断你是否是最后一期
                if ( $periods == $this->account_mod[$this->account_current_nper] +1) {
                    DB::beginTransaction();
                    //判断是否存在逾期费用
                    if (isset($data[$this->input_overdue]) && $data[$this->input_overdue] > 0) {
                        $detail_res[0] = $this->detailOverdue();
                    }
                    //判断是否存在本金费用
                    if (isset($data[$this->input_principal]) && $data[$this->input_principal] > 0) {
                        $detail_res[1] = $this->detailPrincipal();
                    }
                    //利息费用
                    $detail_res[2] = $this->detailInterest();
                    //计算本期未结清的利息--当期应还的利息减实际还息
                    $interest = sprintf('%.2f',$this->order_mod[$this->order_field_order_amount] * $this->order_mod[$this->order_field_order_interest] / 100) - $data[$this->input_interest];
                    //更新订单表数据
                    $this->account_mod[$this->account_order_id] = $data[$this->input_order_id];                                                                          //订单id
                    //$this->account_mod[$this->account_residual_principal] = $this->account_mod[$this->account_residual_principal] + $data[$this->input_amount];              //剩余总本金
                    $this->account_mod[$this->account_residual_interest] = $this->account_mod[$this->account_residual_interest] + $interest;    //剩余总利息
                    $this->account_mod[$this->account_residual_contract] = $this->account_mod[$this->account_residual_contract];                                     //剩余违约金
                    $this->account_mod[$this->account_residual_overdue] = $this->account_mod[$this->account_residual_overdue]
                                                                                + (isset($data[$this->input_overdue]) ? $data[$this->input_overdue] : 0);                   //剩余逾期费
                    $this->account_mod[$this->account_status] = '1';                                                                                                        //当期还款状态
                    $this->account_mod[$this->account_current_nper] = '0';                                                                                                 //当前期数
                    $this->account_mod[$this->account_next_time] = $this->date->getNextAddMonth($this->account_mod[$this->account_next_time],1);                       //下期还款时间
                    $this->account_mod[$this->account_continue_num] = $this->account_mod[$this->account_continue_num] + 1;                                                       //续贷次数
                    $this->account_mod[$this->account_continue_periods_num] = $this->account_mod[$this->account_continue_periods_num] + $data[$this->input_continueNper];   //续贷期数总和
                    $account_res = $this->account_mod->save();
                    //向续贷表添加一条记录
                    $this->continueModel[$this->continue_field_order_id] = $data[$this->input_order_id];                                                //订单id
                    $this->continueModel[$this->continue_field_continue_amount] = $this->order_mod[$this->order_field_order_amount] - (isset($data[$this->input_principal]) ? $data[$this->input_principal]: 0);   //续贷的金额
                    $this->continueModel[$this->continue_field_continue_interest] = $this->order_mod[$this->order_field_order_interest];                   //续贷利息
                    $this->continueModel[$this->continue_field_continue_type] = $this->order_mod[$this->order_field_order_type];                            //续贷类型
                    $this->continueModel[$this->continue_field_continue_periods] = $data[$this->input_continueNper];                                         //续贷期数
                    $this->continueModel[$this->continue_field_continue_date] = $this->account_mod[$this->account_next_time];                                //续贷时间
                    $this->continueModel[$this->continue_field_plan_id] = $this->order_mod[$this->order_field_plan_id];                                       //续贷方案id
                    $this->continueModel[$this->continue_field_create_user] = $this->user_id;                                                                    //操作人id
                    $this->continueModel[$this->continue_field_create_date] = time();                                                                             //操作时间
                    $continue_res = $this->continueModel->save();
                    $detail_res[0]= isset($detail_res[0]) ? $detail_res[0] :true;
                    $detail_res[1]= isset($detail_res[1]) ? $detail_res[1] :true;
                    if ($detail_res[0] === true && $detail_res[1] === true && $detail_res[2] === true && $account_res === true && $continue_res === true) {
                        DB::commit();
                        return '续贷成功';
                    }
                    DB::rollback();
                    return '续贷失败';
                }
                return '不是最后一期，不能续贷';
            }
            return '续贷次数不能超过三次';
        }
        return '不是先息后本，不能续贷';
    }
}