<?php
/**
 * 客户当前账户详情表
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/7
 * Time: 15:52
 */
namespace Finance\FinanceTableMappings;

trait TableRepaymentDetail
{
    protected $detail_id                 = 'id';         //方案id
    protected $detail_type               = 'type';      //类型
    protected $detail_money              = 'principal'; //本金
    protected $detail_comment            = 'comment';    //说明
    protected $detail_reason             = 'reason';     //备注
    protected $detail_date               = 'date';        //用户还款时间
    protected $detail_client_id          = 'client_id'; //用户id
    protected $detail_user_id            = 'create_user';   //操作人id
    protected $detail_create_date        = 'create_date';   //操作时间

    /**
     * return bool
     * 向流水表添加一条还款本金记录
     */
    public function detailPrincipal()
    {
        $data = $this->input;
        $this->accountModel[$this->detail_type] = '收入';
        $this->accountModel[$this->detail_money] = $data[$this->input_principal];
        $this->accountModel[$this->detail_comment] = '还款本金';
        $this->accountModel[$this->detail_reason]  = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $this->accountModel[$this->detail_client_id] = $data[$this->input_client_id];
        $this->accountModel[$this->detail_date] = $data[$this->input_date];
        $this->accountModel[$this->detail_user_id] = '';
        $this->accountModel[$this->detail_create_date] = time();
        return $this->accountModel->save();
    }

    /**
     * return bool
     * 向流水表添加一条还款利息记录
     */
    public function detailInterest()
    {
        $data = $this->input;
        $this->accountModel[$this->detail_type] = '收入';
        $this->accountModel[$this->detail_money] = $data[$this->input_interest];
        $this->accountModel[$this->detail_comment] = '还款利息';
        $this->accountModel[$this->detail_reason] = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $this->accountModel[$this->detail_client_id] = $data[$this->input_client_id];
        $this->accountModel[$this->detail_date] = $data[$this->input_date];
        $this->accountModel[$this->detail_user_id] = '';
        $this->accountModel[$this->detail_create_date] = time();
        return $this->accountModel->save();
    }

    /**
     * return bool
     * 向流水表添加一条手续费记录
     */
    public function detailCommissionFee()
    {
        $data = $this->input;
        $this->accountModel[$this->detail_type] = '收入';
        $this->accountModel[$this->detail_money] = $data[$this->input_commissionFee];
        $this->accountModel[$this->detail_comment] = '手续费';
        $this->accountModel[$this->detail_reason] = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $this->accountModel[$this->detail_client_id] = $data[$this->input_client_id];
        $this->accountModel[$this->detail_date] = $data[$this->input_date];
        $this->accountModel[$this->detail_user_id] = '';
        return $this->accountModel->save();
    }

    /**
     * return bool
     * 向流水表添加一条下户费记录
     */
    public function detailScareFee()
    {
        $data = $this->input;
        $this->accountModel[$this->detail_type] = '收入';
        $this->accountModel[$this->detail_money] = $data[$this->input_scareFee];
        $this->accountModel[$this->detail_comment] = '下户费';
        $this->accountModel[$this->detail_reason] = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $this->accountModel[$this->detail_client_id] = $data[$this->input_client_id];
        $this->accountModel[$this->detail_date] = $data[$this->input_date];
        $this->accountModel[$this->detail_user_id] = '';
        return $this->accountModel->save();
    }

    /**
     * return bool
     * 向流水表添加一条ETC押金记录
     */
    public function detailETCDeposit()
    {
        $data = $this->input;
        $this->accountModel[$this->detail_type] = '收入';
        $this->accountModel[$this->detail_money] = $data[$this->input_ETCDeposit];
        $this->accountModel[$this->detail_comment] = 'ETC押金';
        $this->accountModel[$this->detail_reason] = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $this->accountModel[$this->detail_client_id] = $data[$this->input_client_id];
        $this->accountModel[$this->detail_date] = $data[$this->input_date];
        $this->accountModel[$this->detail_user_id] = '';
        return $this->accountModel->save();
    }

    /**
     * return bool
     * 向流水表添加一条违章押金记录
     */
    public function detailViolationDeposit()
    {
        $data = $this->input;
        $this->accountModel[$this->detail_type] = '收入';
        $this->accountModel[$this->detail_money] = $data[$this->input_violationDeposit];
        $this->accountModel[$this->detail_comment] = '违章押金';
        $this->accountModel[$this->detail_reason] = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $this->accountModel[$this->detail_client_id] = $data[$this->input_client_id];
        $this->accountModel[$this->detail_date] = $data[$this->input_date];
        $this->accountModel[$this->detail_user_id] = '';
        return $this->accountModel->save();
    }

    /**
     * return bool
     * 向流水表添加一条停车费记录
     */
    public function detailParkingFee()
    {
        $data = $this->input;
        $this->accountModel[$this->detail_type] = '收入';
        $this->accountModel[$this->detail_money] = $data[$this->input_parkingFee];
        $this->accountModel[$this->detail_comment] = '停车费';
        $this->accountModel[$this->detail_reason] = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $this->accountModel[$this->detail_client_id] = $data[$this->input_client_id];
        $this->accountModel[$this->detail_date] = $data[$this->input_date];
        $this->accountModel[$this->detail_user_id] = '';
        return $this->accountModel->save();
    }

    /**
     * return bool
     * 向流水表添加一条其他费用记录
     */
    public function detailRest()
    {
        $data = $this->input;
        $this->accountModel[$this->detail_type] = '收入';
        $this->accountModel[$this->detail_money] = $data[$this->input_rest];
        $this->accountModel[$this->detail_comment] = '其他费用';
        $this->accountModel[$this->detail_reason] = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $this->accountModel[$this->detail_client_id] = $data[$this->input_client_id];
        $this->accountModel[$this->detail_date] = $data[$this->input_date];
        $this->accountModel[$this->detail_user_id] = '';
        return $this->accountModel->save();
    }

    /**
     * return bool
     * 向流水表添加一条逾期费用记录
     */
    public function detailOverdue()
    {
        $data = $this->input;
        $this->accountModel[$this->detail_type] = '收入';
        $this->accountModel[$this->detail_money] = $data[$this->input_overdue];
        $this->accountModel[$this->detail_comment] = '逾期费用';
        $this->accountModel[$this->detail_reason] = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $this->accountModel[$this->detail_client_id] = $data[$this->input_client_id];
        $this->accountModel[$this->detail_date] = $data[$this->input_date];
        $this->accountModel[$this->detail_user_id] = '';
        return $this->accountModel->save();
    }

    /**
     * return bool
     * 向流水表添加一条违约费用记录
     */
    public function detailRenege()
    {
        $data = $this->input;
        $this->accountModel[$this->detail_type] = '收入';
        $this->accountModel[$this->detail_money] = $data[$this->input_renege];
        $this->accountModel[$this->detail_comment] = '违约费用';
        $this->accountModel[$this->detail_reason] = isset($data[$this->input_reason]) ? $data[$this->input_reason] : '';
        $this->accountModel[$this->detail_client_id] = $data[$this->input_client_id];
        $this->accountModel[$this->detail_date] = $data[$this->input_date];
        $this->accountModel[$this->detail_user_id] = '';
        return $this->accountModel->save();
    }
}