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
}