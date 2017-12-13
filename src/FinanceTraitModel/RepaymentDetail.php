<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/1
 * Time: 17:03
 */

namespace Finance\FinanceTraitModel;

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
        $result = $this->orderModel->findOrFail($data["$this->input_order_id"]);
        if($result->$this->status_field_is_continue == '1'){
            $continue_res = $this->continueMOdel->where(["$this->continue_field_id",$result->$this->status_field_id],["$this->continue_field_status",'0'])->get();
            if($continue_res->first()){
                $result = $continue_res->first();
            }
        }
        $financing = new Repayment();
        if($result->$this->status_field_order_type == '等本等息'){
            $arr = $financing->getEqualPrincipal($result->$this->status_field_order_amount,$result->$this->status_field_order_interest,$result->$this->status_field_order_periods);
        }elseif($result->order_type == '先息后本'){
            $arr = $financing->getBeforeInterest($result->$this->status_field_order_amount,$result->$this->status_field_order_interest,$result->$this->status_field_order_periods);
        }
        if($result->order_type == '等额本息') {
            $detail_result = $this->detailModel->where("$this->status_field_id", $data[$this->input_order_id])->max("$this->detail_field_current_nper");
            $current_nper = $detail_result->first() ? $detail_result->first->$this->detail_field_current_nper : 0;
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
        if(is_array($res)) {
            if($data["$this->input_principal"] + $data["$this->input_interest"] == $res[$data[$this->input_current_nper]]['rental']){
                return $res;
            }
        }else {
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
            DB::beginTransaction();
            $data['status'] = 1;
            $detail_res = $this->createDetail($data);
            $data[$this->input_rest] = $data[$this->input_rest] + $data[$this->input_commissionFee] + $data[$this->input_scareFee] + $data[$this->input_ETCDeposit] + $data[$this->input_violationDeposit] + $data[$this->input_parkingFee];
            $account_res = $this->createAccount($data);
            if($account_res === true && $detail_res === true){
                DB::commit();
                return true;
            }
            DB::rollback();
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
        if(!$this->checkSettle()){
            if(!$this->nperStatus()){
                if($this->checkRepayment()){
                    $data = $this->input();
                    DB::beginTransaction();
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
                        DB::commit();
                        return '还款成功';
                    }
                    DB::rollback();
                    return '还款失败';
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
        if($data['overdue'] == $data['overdueDay'] * 0.008 * $order_result->$this->status_field_order_amount){
            if(!$this->checkSettle()) {
                if (!$this->nperStatus()) {
                    if ($this->checkRepayment()) {
                        DB::beginTransaction();
                        $account_res = $this->createAccount($data);
                        $order_result = $this->orderMdel->findOrFail($data[$this->input_order_id]);
                        //判断是不是最后一期
                        if ($order_result->$this->status_field_order_periods == $data[$this->input_current_nper]) {
                            $data['status'] = '3';                           //还款状态
                        } else {
                            $data['status'] = '1';                           //还款状态
                        }
                        $detail_res = $this->createDetail($data);
                        if ($account_res === true && $detail_res === true) {
                            DB::commit();
                            return '还款成功';
                        }
                        DB::rollback();
                        return '还款失败';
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
                DB::beginTransaction();
                $account_res = $this->createAccount($data);
                $data['status'] = 2;
                $detail_res = $this->createDetail($data);
                if ($account_res === true && $detail_res === true) {
                    DB::commit();
                    return '还款成功';
                }
                DB::rollback();
                return '还款失败';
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