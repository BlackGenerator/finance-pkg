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

//    public function surplusInterest($res)
//    {
//        $amount = 0;
//        foreach($res as $arr){
//            $amount += $arr['should_interest'];
//        }
//    }

    /**
     * @return mixed
     * 对比当期应还金额分析表单数据
     * 不符合返回，再次提交继续检查
     * 确定之后交给方法处理还款
     */
//    public function checkRepayment()
//    {
//        $data = $this->input;
//        $res = $this->checkout($data);
//        //根据checkout方法，用户如果是等额本息返回值就是一个值，否则就是数组
//        if(is_array($res)) {
//            //用户当前所金额是否与计算出的当期应还总金额相等
//            if($data["$this->input_principal"] + $data["$this->input_interest"] == $res[$data[$this->input_current_nper]]['rental']){
//                return $res;
//            }
//        }else {
//            //等额本息，用户还款不能大于用户剩余应还金额
//            if($data["$this->input_principal"] + $data["$this->input_interest"] <= $res){
//                return $res;
//            }
//        }
//        return false;
//    }



    /**
     * @param Request $request
     * @return mixed
     * 获取操作人信息
     */
    public function getExecPeopleInfo()
    {
//        $result = $this->customerModel->findOrFail($id);
//        return $result;
    }

    /**
     * @param Request $request
     * @return mixed
     * 开始收费
     */
    public function startCharging(){
        $data = $this->input;
        if($this->checkSettle()) {
            $res = $this->checkout($data);
            if(is_array($res)){
                //等本等息、先息后本
                $interest  = $res[0]['should_interest'] - $data[$this->input_interest];     //剩余总利息
            }else{
                //等额本息计算
                $result = $this->averageCapitalPlusInterest($this->order_mod->$this->status_field_order_amount,$this->order_mod->$this->status_field_order_interest,0,$this->order_mod->$this->status_field_order_principal_one);     //剩余总利息
                $interest = $result['interest'] - $data[$this->input_interest];
            }
            $detail_arr = array(
                "$this->detail_order_id" => $data[$this->input_order_id],                       //订单id
                "$this->detail_residual_principal" => 0,                                         //剩余总本金
                "$this->detail_residual_interest" => $interest,                                  //剩余总利息
//            "$this->detail_residual_total" => $this->order_mod->$this->order_amount + $interest,//剩余总金额
                "$this->detail_residual_contract" => 0,                                        //剩余违约金
                "$this->detail_residual_overdue" => 0,                                         //剩余逾期费
                "$this->detail_status" => '1',                                                  //当期还款状态
                "$this->detail_current_nper" => '0',                                           //当前期数
                "$this->detail_current_time" => $$this->date->getNextAddMonth(strtotime($this->order_mod->$this->date),1),          //下期还款时间
            );
            DB::beginTransaction();
            $detail_res = $this->detail_mod->create($detail_arr);
            $account_res[0] = $this->principal();
            $account_res[1] = $this->interest();
            $account_res[2] = $this->commissionFee();
            $account_res[3] = $this->scareFee();
            $account_res[4] = $this->ETCDeposit();
            $account_res[5] = $this->violationDeposit();
            $account_res[6] = $this->parkingFee();
            $account_res[7] = $this->rest();
            if($account_res[0] === true && $account_res[1] === true && $account_res[2] === true &&
                $account_res[3] === true && $account_res[4] === true && $account_res[5] === true && $account_res[6]
                === true && $account_res[7] === true && $detail_res === true){
                DB::commit();
                return true;
            }
            DB::rollback();
        }
        return '当前用户已结清';
    }


    /**
     * @param Request $request
     * @return mixed
     * 正常还款
     */
    public function normal()
    {
        if(!$this->checkSettle()){
            if(!$this->nperStatus()){
                $res = $this->checkout();
                $data = $this->input();
                $this->order_modult = $this->orderMdel->findOrFail($data[$this->input_order_id]);
                $this->detail_mod = $this->detail_mod->where("$this->detail_order_id", $data
                [$this->input_order_id])->get();
                if ($this->detail_mod->first()) {
                    DB::beginTransaction();
                    if($this->order_modult->$this->order_type !== '先息后本'){
                        $account_res[0] = $this->principal();
                    }
                    //判断是不是最后一期
                    if ($this->order_modult->$this->status_field_order_periods == $data[$this->input_current_nper]) {
                        $this->status = '2';
                        $detail_res = $this->lastNper($this->detail_mod->first());
                    } else {
                        $interest = $this->amount($res,$this->order_modult,$data);
                        $account_res[1] = $this->interest();
                        $this->status = '1';
                        $detail_res = $this->repayment($this->detail_mod->first(),$interest);
                    }
                    $account_res[0] = isset($account_res[0]) ? $account_res[0] : true;
                    $account_res[1] = isset($account_res[1]) ? $account_res[1] : true;
                    if ($account_res[0] === true && $account_res[1] === true && $detail_res ===
                        true) {
                        DB::commit();
                        return '还款成功';
                    }
                    DB::rollback();
                    return '还款失败';
                }
            }
            return '当前期数已结清';
        }
        return '已结清';
    }


    /**
     * @param Request $request
     * @return mixed
     * 逾期还款
     */
    public function overdue()
    {
        $data = $this->input;
        $this->order_modult = $this->orderModel->findOrFail($data['order_id']);
        if ($data['overdue'] == $data['overdueDay'] * 0.008 * $this->order_modult->$this->status_field_order_amount) {
        $res = $this->checkout();
        $this->detail_mod = $this->detail_mod->where("$this->detail_order_id", $data[$this->input_order_id])->get();
            if ($this->detail_mod->first()) {    //详情表是否有数据
                DB::beginTransaction();
                $account_res[0] = $this->overdue();
                if ($this->order_modult->$this->order_type !== '先息后本') {
                    $account_res[1] = $this->principal();
                }
                //判断是不是最后一期
                if ($this->order_modult->$this->status_field_order_periods == $data[$this->input_current_nper]) {
                    $detail_arr = $this->lastNper($res, $this->detail_mod->first());
                } else {
                    $interest = $this->amount($res, $this->order_modult, $data);
                    $account_res[2] = $this->interest();
                    $detail_arr = $this->repayment($this->detail_mod->first(), $interest);
                }
                $detail_res = $this->detail_mod->first()->save($detail_arr);
                $account_res[1] = isset($account_res[1]) ? $account_res[1] : true;
                $account_res[2] = isset($account_res[2]) ? $account_res[2] : true;
                if ($account_res[0] === true && $account_res[1] === true && $account_res[2] ===
                    true && $detail_res === true) {
                    DB::commit();
                    return '还款成功';
                }
                DB::rollback();
                return '还款失败';
            }
            return '还款金额不符';
        }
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
        $res = $this->checkout($data);
        $this->detail_mod = $this->detail_mod->where("$this->detail_order_id", $data[$this->input_order_id])->get();
        if ($this->detail_mod->first()) {
            DB::beginTransaction();
            $account_res[0] = $this->principal();
            $account_res[1] = $this->interest();
            if($data[$this->input_renege] > 0){
                $account_res[2] = $this->overdue();
            }
            $account_res[3] = $this->renege();
            $account_res[2] = isset($account_res[2]) ? $account_res[2] : true;
            $data['status'] = 4;
            $detail_arr = $this->lastNper($res, $this->detail_mod->first());
            $detail_res = $this->$this->detail_mod->first()->save();
            if ($account_res[0] === true && $account_res[1] === true && $account_res[2] === true &&
                $account_res[3] === true && $detail_res === true) {
                DB::commit();
                return '还款成功';
            }
            DB::rollback();
            return '还款失败';
        }
    }

    /**
     * @param Request $request
     * @return mixed
     * 结清再贷
     */
    public function settleAgain()
    {
        $data = $this->input;
        $res = $this->checkout();
        if ($this->detail_mod->first()) {
            if ($data[$this->input_overdue] > 0) {
                $account_res[0] = $this->overdue();
            }
            $account_res[1] = $this->principal();
            $account_res[0] = isset($account_res[0]) ? $account_res[0] : true;
            if ($this->order_modult->$this->status_field_order_periods == $data[$this->input_current_nper]) {
                $data['status'] = '2';
                $datail_res = $this->lastNper($res, $this->detail_mod->first());
            }else{
                $interest = $this->amount($res,$this->order_mod,$data);
                $account_res[1] = $this->interest();
                $this->status = '1';
                $datail_res = $this->repayment($this->detail_mod->first(),$interest);
                if ($account_res[0] === true && $account_res[0] === true && $datail_res === true) {
                    DB::commit();
                    return '已结清，重新生成订单';
                }
            }
        }
    }

    /**
     * @param Request $request
     * @return mixed
     * 续贷
     */
    public function continue()
    {
        $data = $this->input;
        $this->order_modult = $this->orderModel->findOrFail($data[$this->input_order_id]);
        if($this->order_modult->$this->status_field_order_type == '先息后本'){
            $this->detail_mod = $this->detail_mod->where("$this->detail_order_id",$data[$this->order_id])->get();
            $count = $this->detail_mod->$this->detail_continue_num;
            if($count < 3){
                if ($this->order_modult->$this->status_field_order_periods == $data[$this->input_current_nper]) {
                    DB::beginTransaction();
                    if ($data[$this->input_overdue] > 0) {
                        $account_res[0] = $this->overdue();
                    }
                    if($data[$this->input_principal] > 0){
                        $account_res[1] = $this->principal();
                    }
                    $data['status'] = '1';
                    //更新订单表数据
                    $this->detail_mod->$this->detail_order_id = $data[$this->input_order_id];
                    //订单id
                    $this->detail_mod->$this->detail_residual_principal = $this->detail_mod->$this->detail_amount - $data[$this->input_amount];        //剩余总本金
                    $this->detail_mod->$this->detail_residual_interest = $this->detail_mod->$this->detail_interest - $data[$this->input_interest];    //剩余总利息
                    $this->detail_mod->$this->detail_residual_contract = $this->detail_mod->$this->detail_orvedue - $data[$this->input_renege]; //剩余违约金
                    $this->detail_mod->$this->detail_residual_overdue = $this->detail_mod->$this->detail_orvedue - $data[$this->input_overdue]; //剩余逾期费
                    $this->detail_mod->$this->detail_status = '1';
                    //当期还款状态
                    $this->detail_mod->$this->detail_current_nper = '0';
                    //当前期数
                    $this->detail_mod->$this->detail_current_time = $this->date->getNextAddMonth(strtotime($this->detail_mod->$this->detail_current_time),1);  //下期还款时间
                        $this->detail_mod->$this->detail_continue_num = $this->detail_mod->$this->continue_num + 1;        //续贷次数
                        $this->detail_mod->$this->detail_continue_periods_num = $this->detail_mod->$this->continue_periods_num + 1;       //续贷期数总和
                        $detail_res = $this->detail_mod->save();
                        $account_res[0]= isset($account_res[0]) ? $account_res[0] :true;
                        $account_res[1]= isset($account_res[1]) ? $account_res[1] :true;
                        if ($account_res[0] === true && $account_res[1] === true && $detail_res === true) {
                            DB::commit();
                            return '续贷成功';
                        }
                        DB::rollback();
                        return '续贷失败';
                    }
                    return '续贷次数不能超过三次';
            }
            return '不是最后一期，不能续贷';
        }
        return '不是先息后本，不能续贷';
    }
}