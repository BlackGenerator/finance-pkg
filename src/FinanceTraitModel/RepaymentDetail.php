<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/1
 * Time: 17:03
 */

namespace Finance\FinanceTraitModel;

use Finance\Util\Date;
use Finance\Util\Repayment;
use Illuminate\Support\Facades\DB;

trait RepaymentDetail
{
    /**
     * @param array $data
     * @return bool
     * 计算金额
     */
    public function checkout(array $data){
        //判断当前用户是否续贷，续贷就取出续贷表未结清的数据，否则就使用订单表的数据
        $result = $this->orderModel->findOrFail($data["$this->input_order_id"]);
        //根据用户贷款的信息，到金额计算取出用户应该还款的详细信息
        $financing = new Repayment();
        if($result->$this->status_field_order_type == '等本等息'){
            $arr = $financing->getEqualPrincipal($result->$this->status_field_order_amount,$result->$this->status_field_order_interest,$result->$this->status_field_order_periods,$result->$this->status_field_order_date);
        }elseif($result->order_type == '先息后本'){
            $arr = $financing->getBeforeInterest($result->$this->status_field_order_amount,$result->$this->status_field_order_interest,$result->$this->status_field_order_periods,$result->$this->status_field_order_date);
        }
        //等额本息根据用户所还的本金计算用户剩余应还的金额
        if($result->order_type == '等额本息') {
                $amount = $result->$this->status_field_order_amount;
                $arr_result = $this->averageCapitalPlusInterest($amount,$data[$this->input_current_nper],$result->$this->order_interest,$result->$this->arr);
                //计算用户应还剩余总金额
               $arr = $arr_result['principal'] + $arr_result['interest'];
        }
        return $arr;
    }

    //等额本息计算
    public function averageCapitalPlusInterest($amount,$nper,$interest,$arrs)
    {
        foreach($arrs as $key=>$value){
            if($nper == ($key+1)){
                $money = $value;
                $amounts = $amount;
            }else{
                $amount -= $value;
            }
        }
        $arr['principal'] = $money;
        $arr['interest'] = $amounts * $interest /100;
        return $arr;
    }

    /**
     * @return mixed
     * 对比当期应还金额分析表单数据
     * 不符合返回，再次提交继续检查
     * 确定之后交给方法处理还款
     */
    public function checkRepayment()
    {
        $data = $this->input;
        $res = $this->checkout($data);
        //根据checkout方法，用户如果是等额本息返回值就是一个值，否则就是数组
        if(is_array($res)) {
            //用户当前所金额是否与计算出的当期应还总金额相等
            if($data["$this->input_principal"] + $data["$this->input_interest"] == $res[$data[$this->input_current_nper]]['rental']){
                return $res;
            }
        }else {
            //等额本息，用户还款不能大于用户剩余应还金额
            if($data["$this->input_principal"] + $data["$this->input_interest"] <= $res){
                return $res;
            }
        }
        return false;
    }

    /**
     * @return bool
     * 判断当前期数是否已还清
     */
    public function nperStatus()
    {
        $nper = $this->input[$this->input_current_nper];
        $detail_res = $this->detailModel->where("$this->detail_field_order_id",$this->input[$this->input_order_id])->max("$this->detail_field_current_nper");
        if($nper <= $detail_res->$this->detail_field_order_id){
            return '当前期数已还清';
        }
        return false;
    }

    /**
     * @param Request $request
     * @return mixed
     * 判断是否结清
     * 可以id或者直接调用返回信息
     */
    public function checkSettle()
    {
        $result = $this->orderModel->findOrFail($this->input[$this->input_order_id]);
        $detail = $this->detailModel->where("$this->detail_field_order_id",$this->input[$this->input_order_id])->get();
        if($detail->first()){
            foreach($detail as $details) {
                if ($details->$this->detail_field_status != '3') {
                    return false;
                }
            }
        }
//        //根据用户所还的金额和用户应该还的总金额进行对比
//        $money =0;
//        $accounts = $this->accountModel->where("$this->account_field_client_id",$result->$this->status_field_user_id)->get();
//        if($accounts->first()){
//            //累加用户还款的总金额
//            foreach($accounts as $account){
//                if($accounts->$this->account_field_type == '收入'){
//                    $money += ($account->$this->account_field_principal + $account->$this->account_field_interest);
//                }
//            }
//            $data = [$result->$this->status_field_order_amount,$result->$this->status_field_order_interest,$result->$this->status_field_order_periods];
//            $arrs = $this->checkout($data);
//            //累加用户应还的总金额
//            if($arrs){
//                if(is_array($arrs)){
//                    $sum = 0;
//                    foreach($arrs as $arr){
//                        $sum += $arr['retal'];
//                    }
//                }else{
//                    $sum = $arrs;
//                }
//                //进行比较
//                if($sum == $money){
//                    return true;
//                }
//            }
//        }
        return false;
    }

    /**
     * @param Request $request
     * @return mixed
     * 获取操作人信息
     */
    public function getExecPeopleInfo($id)
    {
        $result = $this->customerModel->findOrFail($id);
        return $result;
    }

    /**
     * @param Request $request
     * @return mixed
     * 开始收费
     */
    public function startCharging(){
        $date = new Date();
        $data = $this->input;
        $res = $this->checkRepayment();
        if($res){
            $order_res = $this->orderModel->findOrFail($data[$this->input_order_id]);
            $detail_arr = array(
                "$this->detail_order_id" => $data[$this->input_order_id],                     //订单id
                "$this->detail_current_nper" => '0',                                           //当前期数
                "$this->detail_status" => '1',                                                  //当期还款状态
                "$this->detail_current_amount" => $data[$this->input_current_amount],        //当期还款金额
                "$this->detail_current_interest" => $data[$this->input_interest],             //当期还款利息
                "$this->detail_client_id" => $data[$this->input_client_id],                    //用户id
                "$this->detail_user_id" => $this->user()->id,                                    //操作人id
            );
            if(is_array($res)){
                //等本等息、先息后本
                $detail_arr[$this->detail_next_amount] = $res[0]['rest'];                        //下期还款金额
                $detail_arr[$this->detail_current_time] = $res[0]['current_repayment_time'];   //当期还款时间
                $detail_arr[$this->detail_next_time] = $res[0]['next_repayment_time'];          //下期还款时间
                $detail_arr[$this->detail_should_interest] = $res[0]['should_interest'];        //当期应还利息
                $detail_arr[$this->detail_should_money] = $res[0]['should_money'];               //当期应还本金
                $detail_arr[$this->detail_residual_principal] = $order_res->$this->order_amount;//剩余总本金
            }else{
                //等额本息计算
                $order_next = $this->averageCapitalPlusInterest($order_res->$this->order_amount,$order_res->$this->order_interest,($order_res->$this->order_nper + 1),$order_res->$this->order_arr);
                $order_current = $this->averageCapitalPlusInterest($order_res->$this->order_amount,$order_res->$this->order_interest,($order_res->$this->order_nper),$order_res->$this->order_arr);
                $detail_arr[$this->detail_next_amount] = $order_next['principal'] + $order_next['interest'];
                $detail_arr[$this->detail_current_time] = $date->getNextAddMonth(strtotime("$order_res->$this->order_date"),0);
                $detail_arr[$this->detail_next_time] = $date->getNextAddMonth(strtotime("$order_res->$this->order_date"),1);
                $detail_arr[$this->detail_should_interest] = $order_current['principal'];
                $detail_arr[$this->detail_should_money] = 0;
                $detail_arr[$this->detail_residual_principal] = $order_res->$this->order_amount;
            }
            DB::beginTransaction();
            $detail_res = $this->detailModel->create($detail_arr);
            $account_res[0] = $this->principal();
            $account_res[1] = $this->interest();
            $account_res[2] = $this->commissionFee();
            $account_res[3] = $this->scareFee();
            $account_res[4] = $this->ETCDeposit();
            $account_res[5] = $this->violationDeposit();
            $account_res[6] = $this->parkingFee();
            $account_res[7] = $this->rest();
            if($account_res[0] === true && $account_res[1] === true && $account_res[2] === true && $account_res[3] === true && $account_res[4] === true && $account_res[5] === true && $account_res[6] === true && $account_res[7] === true && $detail_res === true){
                DB::commit();
                return true;
            }
            DB::rollback();
        }
        return false;
    }

    /**
     * @param $res
     * @return string
     * 最后一期还款
     */
    public function lastNper($res,$detailModel)
    {
        $data = $this->input;
        $detail_arr = array(
            "$this->detail_current_nper" => $data[$this->input_current_nper],
            "$this->detail_status" => $this->status,                          //还款状态 2--正常结清
            "$this->detail_current_amount" => $data[$this->input_current_amount],
            "$this->detail_overdue" => $detailModel->$this->detail_orvedue - $data[$this->input_overdue],
            "$this->detail_renege" =>  $detailModel->$this->detail_orvedue - $data[$this->input_renege],
        );
        $order_res = $this->orderModel->findOrFail($data[$this->input_order_id]);
        if (is_array($res)) {
            //等本等息、先息后本
            $detail_arr[$this->detail_next_amount] = 0;                                                                         //下期还款金额
            $detail_arr[$this->detail_current_time] = $res[$data[$this->input_current_nper]]['current_repayment_time'];   //当期还款时间
            $detail_arr[$this->detail_next_time] = 0;                                                                            //下期还款时间
            $detail_arr[$this->detail_should_interest] = 0;                                                                      //当期应还利息
            $detail_arr[$this->detail_should_money] = $res[$data[$this->input_current_nper]]['should_money'];               //当期应还本金
            $detail_arr[$this->detail_residual_principal] = 0;   //剩余总本金
        } else {
            //等额本息计算
            $order_current = $this->averageCapitalPlusInterest($order_res->$this->order_amount, $order_res->$this->order_interest, ($order_res->$this->order_nper), $order_res->$this->order_arr);
            $detail_arr[$this->detail_next_amount] = 0;
            $detail_arr[$this->detail_current_time] = $date->getNextAddMonth(strtotime("$order_res->$this->order_date"), 0);
            $detail_arr[$this->detail_next_time] = 0;
            $detail_arr[$this->detail_should_interest] = 0;
            $detail_arr[$this->detail_should_money] = $order_current['principal'];
            $detail_arr[$this->detail_residual_principal] = 0;
        }
        return $detail_arr;
    }

    /**
     * @param $res
     * 正常还款
     */
    public function repayment($res,$detailModel)
    {
        $data = $this->input;
        $detail_arr = array(
            "$this->detail_current_nper" => $data[$this->input_current_nper],
            "$this->detail_status" => $this->status,                      //还款状态 1--正常还款
            "$this->detail_current_amount" => $data[$this->input_current_amount],
            "$this->detail_overdue" => $data[$this->input_overdue] + $detailModel->$this->detail_orvedue,
            "$this->detail_renege" =>  $detailModel->$this->detail_orvedue + $data[$this->input_renege],
        );
        $order_res = $this->orderModel->findOrFail($data[$this->input_order_id]);
        if (is_array($res)) {
            //等本等息、先息后本
            $detail_arr[$this->detail_next_amount] = $res[$data[$this->input_current_nper]]['rest'];                        //下期还款金额
            $detail_arr[$this->detail_current_time] = $res[$data[$this->input_current_nper]]['current_repayment_time'];   //当期还款时间
            $detail_arr[$this->detail_next_time] = $res[$data[$this->input_current_nper]]['next_repayment_time'];          //下期还款时间
            $detail_arr[$this->detail_should_interest] = $res[$data[$this->input_current_nper]]['should_interest'];        //当期应还利息
            $detail_arr[$this->detail_should_money] = $res[$data[$this->input_current_nper]]['should_money'];               //当期还款本金
            $detail_arr[$this->detail_residual_principal] = $detailModel->first()->$this->detail_residual_principal - $data[$this->input_amount]; //剩余总本金
        } else {
            $order_next = $this->averageCapitalPlusInterest($order_res->$this->order_amount, $order_res->$this->order_interest, ($order_res->$this->order_nper + 1), $order_res->$this->order_arr);
            $order_current = $this->averageCapitalPlusInterest($order_res->$this->order_amount, $order_res->$this->order_interest, ($order_res->$this->order_nper), $order_res->$this->order_arr);
            //等额本息计算
            $detail_arr[$this->detail_next_amount] = $order_next['principal'] + $order_next['interest'];
            $detail_arr[$this->detail_current_time] = $date->getNextAddMonth(strtotime("$order_res->$this->order_date"), $data[$this->current_nper]);
            $detail_arr[$this->detail_next_time] = $date->getNextAddMonth(strtotime("$order_res->$this->order_date"), $data[$this->current_nper] + 1);
            $detail_arr[$this->detail_should_interest] = $order_current['interest'];
            $detail_arr[$this->detail_should_money] = $order_current['principal'];
            $detail_arr[$this->detail_residual_principal] = $detailModel->first()->$this->detail_residual_principal - $data[$this->input_amount];
        }
        return $detail_arr;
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
                if($res = $this->checkRepayment()) {
                    $data = $this->input();
                    $order_result = $this->orderMdel->findOrFail($data[$this->input_order_id]);
                    $detailModel = $this->detailModel->where("$this->detail_order_id", $data[$this->input_order_id])->get();
                    if ($detailModel->first()) {
                        DB::beginTransaction();
                        if($order_result->$this->order_type !== '先息后本'){
                            $account_res[0] = $this->principal();
                        }
                        //判断是不是最后一期
                        if ($order_result->$this->status_field_order_periods == $data[$this->input_current_nper]) {
                            $this->status = '2';
                            $detail_arr = $this->lastNper($res,$detailModel);
                        } else {
                            $account_res[1] = $this->interest();
                            $this->status = '1';
                            $detail_arr = $this->repayment($res);
                        }
                        $detail_res = $detailModel->save($detail_arr);
                        $account_res[0] = isset($account_res[0]) ?: true;
                        $account_res[1] = isset($account_res[1]) ?: true;
                        if ($account_res[0] === true && $account_res[1] === true && $detail_res === true) {
                            DB::commit();
                            return '还款成功';
                        }
                        DB::rollback();
                        return '还款失败';
                    }
                }
                return '金额不符';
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
        $order_result = $this->orderModel->findOrFail($data['order_id']);
        if ($data['overdue'] == $data['overdueDay'] * 0.008 * $order_result->$this->status_field_order_amount) {
            if (!$this->checkSettle()) {
                if (!$this->nperStatus()) {
                    if ($res = $this->checkRepayment()) {
                        $detailModel = $this->detailModel->where("$this->detail_order_id", $data[$this->input_order_id])->get();
                        if ($detailModel->first()) {
                            DB::beginTransaction();
                            $account_res[0] = $this->overdue();
                            if($order_result->$this->order_type !== '先息后本'){
                                $account_res[1] = $this->principal();
                            }
                            //判断是不是最后一期
                            if ($order_result->$this->status_field_order_periods == $data[$this->input_current_nper]) {
                                $detail_arr = $this->lastNper($res, $detailModel);
                            } else {
                                $account_res[2] = $this->interest();
                                $detail_arr = $this->repayment($res, $detailModel);
                            }
                            $detail_res = $detailModel->save($detail_arr);
                            $account_res[1] = isset($account_res[1]) ?: true;
                            $account_res[2] = isset($account_res[2]) ?: true;
                            if ($account_res[0] === true && $account_res[1] === true && $account_res[2] === true && $detail_res === true) {
                                DB::commit();
                                return '还款成功';
                            }
                            DB::rollback();
                            return '还款失败';
                        }
                    }
                    return '还款金额不符';
                }
                return '当前期数已结清';
            }
            return '已结清';
        }
        return '逾期金额不符';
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
        if(!$this->checkSettle()){
            $res = $this->checkout($data);
            //计算剩余的总金额
            if(is_array($res)){
                $order_result = $this->orderModel->findOrFail($data[$this->input_order_id]);
                $sum = 0;
                for ($i = $data[$this->input_current_nper]; $i <= $order_result->$this->status_field_order_periods; $i++) {
                    $sum += $res[$i]['rental'];
                }
            }else{
                $sum = $res;
            }
            if ($sum == $data[$this->input_principal] + $data[$this->input_interest]) {

                $detailModel = $this->detailModel->where("$this->detail_order_id", $data[$this->input_order_id])->get();
                if ($detailModel->first()) {
                    DB::beginTransaction();
                    $account_res[0] = $this->principal();
                    $account_res[1] = $this->interest();
                    if($data[$this->input_renege] > 0){
                        $account_res[2] = $this->overdue();
                    }
                    $account_res[3] = $this->renege();
                    $account_res[2] = isset($account_res[2]) ?: true;
                    $data['status'] = 4;
                    $detail_res = $this->lastNper($res, $detailModel);
                    if ($account_res[0] === true && $account_res[1] === true && $account_res[2] === true && $account_res[3] === true && $detail_res === true) {
                        DB::commit();
                        return '还款成功';
                    }
                    DB::rollback();
                    return '还款失败';
                }
            }
            return '一次结清金额不符';
        }
        return '已结清';
    }

    /**
     * @param Request $request
     * @return mixed
     * 结清再贷
     */
    public function settleAgain()
    {
        $data = $this->input;
        $check = $this->checkSettle();
        if (!$check) {
            $order_result = $this->orderModel->findOrFail($data[$this->input_order_id]);
            if ($order_result->$this->status_field_order_periods == $data[$this->input_current_nper]) {
                $res = $this->checkout();
                if($res){
                    $account_res = $this->createAccount($data);
                    $data['status'] = '4';
                    $detail_res = $this->createDetail($data);
                    if ($account_res === true && $detail_res === true) {
                        return true;
                    }
                }
                return false;
            } else {
                return '是否一次结清？';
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
        $check = $this->checkSettle();
        if (!$check) {
            $data = $this->input;
            $order_result = $this->orderModel->findOrFail($data[$this->input_order_id]);
            if($order_result->$this->status_field_order_type == '先息后本'){
                $count = $this->continueModel->where("$this->continue_field_order_id",$data[$this->input_order_id])->count("$this->continue_field_id");
                if($count < 3){
                    if ($order_result->$this->status_field_order_periods == $data[$this->input_current_nper]) {
                        if($data[$this->input_principal] >= $order_result->$this->status_field_order_amount * 0.3){
                            DB::beginTransaction();
                            $account_res = $this->createAccount($data);
                            $data['status'] = '4';
                            $detail_res = $this->createDetail($data);
                            if($account_res === true && $detail_res === true) {
                                $order_result->$this->status_field_is_continue = '1';
                                $order_res = $order_result->save();
                                $continue_arr = array(
                                    'continue_nper'     => $data["$this->input_continueNper"],
                                    'continue_Date'     => $data["$this->input_continueDate"],
                                    'continue_order_id' => $data["$this->input_order_id"],
                                    'continue_amount'   => $order_result->$this->status_field_order_amount,
                                    'continue_interest' => $order_result->$this->status_field_order_interest,
                                    'continue_statu'     => '0',
                                    'continue_client_id'=> $data["$this->input_client_id"],
                                    'continue_user_id'  => $this->user()->id,
                                );
                                $continue_res = $this->createcontinue($continue_arr);
                                if($order_res === true && $continue_res === true){
                                    DB::commit();
                                    return '续贷成功';
                                }
                                DB::rollback();
                                return '续贷失败';
                            }
                            return '还款失败';
                        }
                        return '需要续贷的话，还款金额必须大于贷款金额的30%';
                    }
                    return '续贷次数不能超过三次';
                }
                return '不是最后一期，不能续贷';
            }
            return '不是先息后本，不能续贷';
        }
        return '当前已结清';
    }
}