<?php
/**
 * 客户当前账户详情表
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/7
 * Time: 15:52
 */
namespace Finance\FinanceTableMappings;

trait TableRepaymentAccount
{
    protected $account_id                 = 'id';         //方案id
    protected $account_type               = 'type';      //类型
    protected $account_money              = 'principal'; //本金
    protected $account_reason             = 'interest';  //利息
    protected $account_client_id          = 'client_id'; //用户id
    protected $account_user_id            = 'user_id';   //操作人id

    /**
     * return bool
     * 向流水表添加一条还款本金记录
     */
    public function principal()
    {
        $data = $this->input;
        $account_arr = array(
            "$this->account_type" => '收入',
            "$this->account_money" => $data[$this->input_principal],
            "$this->account_reason" => '还款本金',
            "$this->account_client_id" => $data[$this->input_client_id],
            "$this->account_date" => $data[$this->input_date],
            "$this->account_user_id" => $this->user()->id,
        );
        $account = new account;
        return $account->create($account_arr);
    }

    /**
     * return bool
     * 向流水表添加一条还款利息记录
     */
    public function interest()
    {
        $data = $this->input;
        $account_arr = array(
            "$this->account_type" => '收入',
            "$this->account_money" => $data[$this->input_interest],
            "$this->account_reason" => '还款利息',
            "$this->account_client_id" => $data[$this->input_client_id],
            "$this->account_date" => $data[$this->input_date],
            "$this->account_user_id" => $this->user()->id,
        );
        $account = new account;
        return $account->create($account_arr);
    }

    /**
     * return bool
     * 向流水表添加一条手续费记录
     */
    public function commissionFee()
    {
        $data = $this->input;
        $account_arr = array(
            "$this->account_type" => '收入',
            "$this->account_money" => $data[$this->input_commissionFee],
            "$this->account_reason" => '手续费',
            "$this->account_client_id" => $data[$this->input_client_id],
            "$this->account_date" => $data[$this->input_date],
            "$this->account_user_id" => $this->user()->id,
        );
        $account = new account;
        return $account->create($account_arr);
    }

    /**
     * return bool
     * 向流水表添加一条下户费记录
     */
    public function scareFee()
    {
        $data = $this->input;
        $account_arr = array(
            "$this->account_type" => '收入',
            "$this->account_money" => $data[$this->input_scareFee],
            "$this->account_reason" => '下户费',
            "$this->account_client_id" => $data[$this->input_client_id],
            "$this->account_date" => $data[$this->input_date],
            "$this->account_user_id" => $this->user()->id,
        );
        $account = new account;
        return $account->create($account_arr);
    }

    /**
     * return bool
     * 向流水表添加一条ETC押金记录
     */
    public function ETCDeposit()
    {
        $data = $this->input;
        $account_arr = array(
            "$this->account_type" => '收入',
            "$this->account_money" => $data[$this->input_ETCDeposit],
            "$this->account_reason" => 'ETC押金',
            "$this->account_client_id" => $data[$this->input_client_id],
            "$this->account_date" => $data[$this->input_date],
            "$this->account_user_id" => $this->user()->id,
        );
        $account = new account;
        return $account->create($account_arr);
    }

    /**
     * return bool
     * 向流水表添加一条违章押金记录
     */
    public function violationDeposit()
    {
        $data = $this->input;
        $account_arr = array(
            "$this->account_type" => '收入',
            "$this->account_money" => $data[$this->input_violationDeposit],
            "$this->account_reason" => '违章押金',
            "$this->account_client_id" => $data[$this->input_client_id],
            "$this->account_date" => $data[$this->input_date],
            "$this->account_user_id" => $this->user()->id,
        );
        $account = new account;
        return $account->create($account_arr);
    }

    /**
     * return bool
     * 向流水表添加一条停车费记录
     */
    public function parkingFee()
    {
        $data = $this->input;
        $account_arr = array(
            "$this->account_type" => '收入',
            "$this->account_money" => $data[$this->input_parkingFee],
            "$this->account_reason" => '停车费',
            "$this->account_client_id" => $data[$this->input_client_id],
            "$this->account_date" => $data[$this->input_date],
            "$this->account_user_id" => $this->user()->id,
        );
        $account = new account;
        return $account->create($account_arr);
    }

    /**
     * return bool
     * 向流水表添加一条其他费用记录
     */
    public function rest()
    {
        $data = $this->input;
        $account_arr = array(
            "$this->account_type" => '收入',
            "$this->account_money" => $data[$this->input_rest],
            "$this->account_reason" => '其他费用',
            "$this->account_client_id" => $data[$this->input_client_id],
            "$this->account_date" => $data[$this->input_date],
            "$this->account_user_id" => $this->user()->id,
        );
        $account = new account;
        return $account->create($account_arr);
    }

    /**
     * return bool
     * 向流水表添加一条逾期费用记录
     */
    public function overdue()
    {
        $data = $this->input;
        $account_arr = array(
            "$this->account_type" => '收入',
            "$this->account_money" => $data[$this->input_overdue],
            "$this->account_reason" => '逾期费用',
            "$this->account_client_id" => $data[$this->input_client_id],
            "$this->account_date" => $data[$this->input_date],
            "$this->account_user_id" => $this->user()->id,
        );
        $account = new account;
        return $account->create($account_arr);
    }

    /**
     * return bool
     * 向流水表添加一条违约费用记录
     */
    public function renege()
    {
        $data = $this->input;
        $account_arr = array(
            "$this->account_type" => '收入',
            "$this->account_money" => $data[$this->input_renege],
            "$this->account_reason" => '违约费用',
            "$this->account_client_id" => $data[$this->input_client_id],
            "$this->account_date" => $data[$this->input_date],
            "$this->account_user_id" => $this->user()->id,
        );
        $account = new account;
        return $account->create($account_arr);
    }
}