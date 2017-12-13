<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/1
 * Time: 17:03
 */

namespace Finance\FinanceTraitModel;

use Finance\Util\Repayment;

trait RepaymentDetail
{
    /**
     * @param Request $request
     * @return mixed
     * 对比当期应还金额分析表单数据
     * 不符合返回，再次提交继续检查
     * 确定之后交给方法处理还款
     */
    public function checkout(array $data){
        $result = $this->orderModel->findOrFail($data["$this->input_order_id"]);
        $financing = new Repayment();
        if($result->$this->status_field_order_type == '等本等息'){
            $arr = $financing->getEqualPrincipal($result->$this->status_field_order_amount,$result->$this->status_field_order_interest,$result->$this->status_field_order_periods);
        }elseif($result->order_type == '先息后本'){
            $arr = $financing->getBeforeInterest($result->$this->status_field_order_amount,$result->$this->status_field_order_interest,$result->$this->status_field_order_periods);
        }
        if($result->order_type == '等额本息') {
            $detail_result = $this->detailModel->where("$this->status_field_id", $data[$this->input_order_id])->max("$this->detail_field_current_nper");
            $current_nper = $detail_result->first() ? $detail_result[0]->$this->detail_field_current_nper : 0;
            $accounts = $this->account->where("$this->account_field_client_id", $data[$this->input_client_id])->get();
            $sum = 0;
            if ($accounts->first()) {
                foreach ($accounts as $account) {
                    $sum += $account->$this->account_field_principal;
                }
            }
            $arr = ($result->$this->status_field_order_amount  - $sum) * $result->$this->status_field_order_interest /100 * ($result->$this->status_field_order_periods - $current_nper);  //剩余总金额
        }
        return $arr;
    }

    /*检验每一期的金额是否正确
     * return bool
     */
    public function checkRepayment()
    {
        $input = $this->input;
        $res = $this->checkout($input);
        if(is_array($res)) {
            if($input["$this->input_principal"] + $input["$this->input_interest"] == $res[$input[$this->input_current_nper]]['rental']){
                return $res;
            }
        }else {
            if($input["$this->input_principal"] + $input["$this->input_interest"] <= $res){
                return $res;
            }
        }
        return false;
    }

    /*向流水表添加一条记录
     * param array $data
     * return bool
     */
    public function createAccount(array $data)
    {
        $principal = isset($data[$this->input_principal]) ?: '0';
        $interest  = isset($data[$this->input_interest]) ?: '0';
        $overdue   = isset($data[$this->input_overdue]) ?: '0';
        $renege    = isset($data[$this->input_renege]) ?: '0';
        $rest      = isset($data[$this->input_rest]) ?: '0';
        $account_arr = array(
            "$this->account_field_principal" => $principal,               //本金
            "$this->account_field_interest"  => $interest,                //利息
            "$this->account_field_overdue"   => $overdue,                 //逾期费
            "$this->account_field_renege"    => $renege,                  //违约
            "$this->account_field_rest"       => $rest,                    //其他
            "$this->account_field_total"      => $principal + $interest + $overdue + $renege + $rest,//总计
            "$this->account_field_type"       => $data[$this->input_type],                    //类型
            "$this->account_field_date"       => $data[$this->input_date],                    //时间
            "$this->account_field_remark"     => $data[$this->input_remark],                 //备注
            "$this->account_field_client"     => $data[$this->input_client_id],              //用户id
            "$this->account_field_user_id"    => $this->user()->id,                            //操作人id
        );
        return $account_res = $this->accountModel->create($account_arr);
    }

    /*向详情添加一条记录
     * param array $data
     * return bool
     */
    public function createDetail(array $data)
    {
        $detail_arr = array(
            "$this->detail_field_current_nper" => $data[$this->input_current_nper],   //当前还款期数
            "$this->detail_field_status"        => $data['status'],                     //还款状态
            "$this->detail_field_plan_id"       => $data[$this->input_plan_id],        //方案id
            "$this->detail_field_order_id"      => $data[$this->input_order_id],       //订单id
            "$this->detail_field_client_id"     => $data[$this->input_client_id],      //用户id
            "$this->detail_field_user_id"       => $this->user()->id,                    //操作人id
        );
        return $detail_res =$this->detailModel->create($detail_arr);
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
        $money =0;
        $accounts = $this->accountModel->where("$this->account_field_client_id",$result->$this->status_field_user_id)->get();
        if($accounts->first()){
            foreach($accounts as $account){
                if($accounts->$this->account_field_type == '收入'){
                    $money += ($account->$this->account_field_principal + $account->$this->account_field_interest);
                }
            }
            $data = [$result->$this->status_field_order_amount,$result->$this->status_field_order_interest,$result->$this->status_field_order_periods];
            $arrs = $this->checkout($data);
            if($arrs){
                if(is_array($arrs)){
                    $sum = 0;
                    foreach($arrs as $arr){
                        $sum += $arr['retal'];
                    }
                }else{
                    $sum = $arrs;
                }
                if($sum == $money){
                    return true;
                }
            }
        }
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
        $data = $this->input;
        $res = $this->checkRepayment();
        $zeroMoney = $res[0]['retal'];
        if($zeroMoney == $data[$this->input_interest]){
            $data['status'] = 1;
            $detail_res = $this->createDetail($data);
            $data[$this->input_rest] = $data[$this->input_rest] + $data[$this->input_commissionFee] + $data[$this->input_scareFee] + $data[$this->input_ETCDeposit] + $data[$this->input_violationDeposit] + $data[$this->input_parkingFee];
            $account_res = $this->createAccount($data);
            if($account_res === true && $detail_res === true){
                return true;
            }
        }
        return false;
    }

    /**
     * @param Request $request
     * @return mixed
     * 正常还款
     */
    public function normal()
    {
        $data = $this->input();
        $check = $this->checkSettle();
        if($check){
            $res = $this->checkRepayment();
            if($res){
                $account_res = $this->createAccount($data);
                //判断是不是最后一期
                $order_result = $this->orderMdel->findOrFail($data[$this->input_order_id]);
                if($order_result->$this->status_field_order_periods == $data[$this->input_current_nper]){
                    $data['status'] = '3';                           //还款状态
                }else{
                    $data['status'] = '1';                           //还款状态
                }
                $detail_res = $this->createDetail($data);
                if($account_res === true && $detail_res === true){
                    return true;
                }
            }
        }
        return false;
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
        if($data['overdue'] == $data['overdueDay'] * 0.008 * $order_result->$this->status_field_order_amount){
            $check = $this->checkSettle();
            if($check){
                $res = $this->checkRepayment();
                if($res){
                    $account_res = $this->createAccount($data);
                    $order_result = $this->orderMdel->findOrFail($data[$this->input_order_id]);
                    //判断是不是最后一期
                    if($order_result->$this->status_field_order_periods == $data[$this->input_current_nper]){
                        $data['status'] = '3';                           //还款状态
                    }else{
                        $data['status'] = '1';                           //还款状态
                    }
                    $detail_res = $this->createDetail($data);
                    if($account_res === true && $detail_res === true){
                        return true;
                    }
                }
            }
        }
        return false;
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
        $check = $this->checkSettle();
        if($check){
            $res = $this->checkout($data);
            if($res) {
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
                    $account_res = $this->createAccount($data);
                    $data['status'] = 2;
                    $detail_res = $this->createDetail($data);
                    if ($account_res === true && $detail_res === true) {
                        return true;
                    }
                }
            }
        }
        return false;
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
        if ($check) {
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
        $data = $this->input;
        $check = $this->checkSettle();
        if ($check) {
          //验证当前用户的还款达没达到贷款金额的60%
            $res = $this->checkout($data);
            if(is_array($res)){
                $money = 0;
                $accounts = $this->accountModel->where($this->account_field_client_id , $data[$this->input_client_id])->get();
                foreach($accounts as $account){
                    if($account->$this->account_field_type == '收入'){
                        $money += $account->$this->account_field_principal;
                    }
                }
            }else{
                $money = $res;
            }
            $order_res = $this->orderModel->findOrFail($data[$this->input_order_id]);
            if($money >= ($order_res->$this->status_field_order_amount) * 0.6){

            }
        }
    }

}