<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/7
 * Time: 15:52
 */
namespace Finance\FinanceTraitModel;

trait TableRepaymentAccount
{
    protected $account_field_id                 = 'id';         //方案id
    protected $account_field_type               = 'type';      //类型
    protected $account_field_principal         = 'principal'; //本金
    protected $account_field_interest          = 'interest';  //利息
    protected $account_field_overdue           = 'overdue';   //逾期费
    protected $account_field_renege            = 'renege ';    //违约费
    protected $account_field_rest               = 'rest';       //其他
    protected $account_field_total              = 'total ';    //总计
    protected $account_field_date                = 'date';      //操作日期
    protected $account_field_remark             = 'remark';    //备注
    protected $account_field_client_id          = 'client_id'; //用户id
    protected $account_field_user_id            = 'user_id';   //操作人id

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

}