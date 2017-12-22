<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/14
 * Time: 15:35
 */
namespace Finance\FinanceTrait;
use App\Models\FinancingDetail;
use App\Models\RepaymentDetail;

trait FinanceDetailExec
{
    /**
     * return bool
     * 向流水表添加一条还款本金记录
     */
    public function detailPrincipal()
    {
        $data = $this->input;
        if($this->repayment_detail_type == '收入'){
            $detailModel = new RepaymentDetail();
        }else{
            $detailModel = new FinancingDetail();
        }
        $detailModel[$this->detail_type] = $this->repayment_detail_type;
        $detailModel[$this->detail_money] = $data[$this->input_principal];
        $detailModel[$this->detail_comment] = '还款本金';
        $detailModel[$this->detail_reason]  = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $detailModel[$this->detail_order_id] = $data[$this->input_order_id];
        $detailModel[$this->detail_date] = $data[$this->input_date];
        $detailModel[$this->detail_create_user] = $this->user_id;
        $detailModel[$this->detail_create_date] = date('Y-m-d H:i:s',time());
        return $detailModel->save();
    }

    /**
     * return bool
     * 向流水表添加一条还款利息记录
     */
    public function detailInterest()
    {
        $data = $this->input;
        if($this->repayment_detail_type == '收入'){
            $detailModel = new RepaymentDetail();
        }else{
            $detailModel = new FinancingDetail();
        }
        $detailModel[$this->detail_type] = $this->repayment_detail_type;
        $detailModel[$this->detail_money] = $data[$this->input_interest];
        $detailModel[$this->detail_comment] = '还款利息';
        $detailModel[$this->detail_reason] = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $detailModel[$this->detail_order_id] = $data[$this->input_order_id];
        $detailModel[$this->detail_date] = $data[$this->input_date];
        $detailModel[$this->detail_create_user] = $this->user_id;
        $detailModel[$this->detail_create_date] = date('Y-m-d H:i:s',time());
        return $detailModel->save();
    }

    /**
     * return bool
     * 向流水表添加一条手续费记录
     */
    public function detailCommissionFee()
    {
        $data = $this->input;
        if($this->repayment_detail_type == '收入'){
            $detailModel = new RepaymentDetail();
        }else{
            $detailModel = new FinancingDetail();
        }
        $detailModel[$this->detail_type] = $this->repayment_detail_type;
        $detailModel[$this->detail_money] = $data[$this->input_commissionFee];
        $detailModel[$this->detail_comment] = '手续费';
        $detailModel[$this->detail_reason] = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $detailModel[$this->detail_order_id] = $data[$this->input_order_id];
        $detailModel[$this->detail_date] = $data[$this->input_date];
        $detailModel[$this->detail_create_user] = $this->user_id;
        $detailModel[$this->detail_create_date] = date('Y-m-d H:i:s',time());
        return $detailModel->save();
    }

    /**
     * return bool
     * 向流水表添加一条下户费记录
     */
    public function detailScareFee()
    {
        $data = $this->input;
        if($this->repayment_detail_type == '收入'){
            $detailModel = new RepaymentDetail();
        }else{
            $detailModel = new FinancingDetail();
        }
        $detailModel[$this->detail_type] = $this->repayment_detail_type;
        $detailModel[$this->detail_money] = $data[$this->input_scareFee];
        $detailModel[$this->detail_comment] = '下户费';
        $detailModel[$this->detail_reason] = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $detailModel[$this->detail_order_id] = $data[$this->input_order_id];
        $detailModel[$this->detail_date] = $data[$this->input_date];
        $detailModel[$this->detail_create_user] = $this->user_id;
        $detailModel[$this->detail_create_date] = date('Y-m-d H:i:s',time());
        return $detailModel->save();
    }

    /**
     * return bool
     * 向流水表添加一条ETC押金记录
     */
    public function detailETCDeposit()
    {
        $data = $this->input;
        if($this->repayment_detail_type == '收入'){
            $detailModel = new RepaymentDetail();
        }else{
            $detailModel = new FinancingDetail();
        }
        $detailModel[$this->detail_type] = $this->repayment_detail_type;
        $detailModel[$this->detail_money] = $data[$this->input_ETCDeposit];
        $detailModel[$this->detail_comment] = 'ETC押金';
        $detailModel[$this->detail_reason] = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $detailModel[$this->detail_order_id] = $data[$this->input_order_id];
        $detailModel[$this->detail_date] = $data[$this->input_date];
        $detailModel[$this->detail_create_user] = $this->user_id;
        $detailModel[$this->detail_create_date] = date('Y-m-d H:i:s',time());
        return $detailModel->save();
    }

    /**
     * return bool
     * 向流水表添加一条违章押金记录
     */
    public function detailViolationDeposit()
    {
        $data = $this->input;
        if($this->repayment_detail_type == '收入'){
            $detailModel = new RepaymentDetail();
        }else{
            $detailModel = new FinancingDetail();
        }
        $detailModel[$this->detail_type] = $this->repayment_detail_type;
        $detailModel[$this->detail_money] = $data[$this->input_violationDeposit];
        $detailModel[$this->detail_comment] = '违章押金';
        $detailModel[$this->detail_reason] = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $detailModel[$this->detail_order_id] = $data[$this->input_order_id];
        $detailModel[$this->detail_date] = $data[$this->input_date];
        $detailModel[$this->detail_create_user] = $this->user_id;
        $detailModel[$this->detail_create_date] = date('Y-m-d H:i:s',time());
        return $detailModel->save();
    }

    /**
     * return bool
     * 向流水表添加一条停车费记录
     */
    public function detailParkingFee()
    {
        $data = $this->input;
        if($this->repayment_detail_type == '收入'){
            $detailModel = new RepaymentDetail();
        }else{
            $detailModel = new FinancingDetail();
        }
        $detailModel[$this->detail_type] = $this->repayment_detail_type;
        $detailModel[$this->detail_money] = $data[$this->input_parkingFee];
        $detailModel[$this->detail_comment] = '停车费';
        $detailModel[$this->detail_reason] = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $detailModel[$this->detail_order_id] = $data[$this->input_order_id];
        $detailModel[$this->detail_date] = $data[$this->input_date];
        $detailModel[$this->detail_create_user] = $this->user_id;
        $detailModel[$this->detail_create_date] = date('Y-m-d H:i:s',time());
        return $detailModel->save();
    }

    /**
     * return bool
     * 向流水表添加一条其他费用记录
     */
    public function detailRest()
    {
        $data = $this->input;
        if($this->repayment_detail_type == '收入'){
            $detailModel = new RepaymentDetail();
        }else{
            $detailModel = new FinancingDetail();
        }
        $detailModel[$this->detail_type] = $this->repayment_detail_type;
        $detailModel[$this->detail_money] = $data[$this->input_rest];
        $detailModel[$this->detail_comment] = '其他费用';
        $detailModel[$this->detail_reason] = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $detailModel[$this->detail_order_id] = $data[$this->input_order_id];
        $detailModel[$this->detail_date] = $data[$this->input_date];
        $detailModel[$this->detail_create_user] = $this->user_id;
        $detailModel[$this->detail_create_date] = date('Y-m-d H:i:s',time());
        return $detailModel->save();
    }

    /**
     * return bool
     * 向流水表添加一条逾期费用记录
     */
    public function detailOverdue()
    {
        $data = $this->input;
        if($this->repayment_detail_type == '收入'){
            $detailModel = new RepaymentDetail();
        }else{
            $detailModel = new FinancingDetail();
        }
        $detailModel[$this->detail_type] = $this->repayment_detail_type;
        $detailModel[$this->detail_money] = $data[$this->input_overdue];
        $detailModel[$this->detail_comment] = '逾期费用';
        $detailModel[$this->detail_reason] = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $detailModel[$this->detail_order_id] = $data[$this->input_order_id];
        $detailModel[$this->detail_date] = $data[$this->input_date];
        $detailModel[$this->detail_create_user] = $this->user_id;
        $detailModel[$this->detail_create_date] = date('Y-m-d H:i:s',time());
        return $detailModel->save();
    }

    /**
     * return bool
     * 向流水表添加一条违约费用记录
     */
    public function detailRenege()
    {
        $data = $this->input;
        if($this->repayment_detail_type == '收入'){
            $detailModel = new RepaymentDetail();
        }else{
            $detailModel = new FinancingDetail();
        }
        $detailModel[$this->detail_type] = $this->repayment_detail_type;
        $detailModel[$this->detail_money] = $data[$this->input_renege];
        $detailModel[$this->detail_comment] = '违约费用';
        $detailModel[$this->detail_reason] = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $detailModel[$this->detail_order_id] = $data[$this->input_order_id];
        $detailModel[$this->detail_date] = $data[$this->input_date];
        $detailModel[$this->detail_create_user] = $this->user_id;
        $detailModel[$this->detail_create_date] = date('Y-m-d H:i:s',time());
        return $detailModel->save();
    }
}