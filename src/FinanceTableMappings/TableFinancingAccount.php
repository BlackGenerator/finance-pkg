<?php
namespace Finance\FinanceTableMappings;
/**
 * 融资订单详情表
 * Created by PhpStorm.
 * User: phper
 * Date: 2017/12/21
 * Time: 15:38
 */
trait TableFinancingAccount
{
    protected $account_field_id                     = 'id';                 //id
    protected $account_field_order_id               = 'order_id';           //
    protected $account_field_surplus_total          = 'surplus_total';      //剩余总金额
    protected $account_field_surplus_principal      = 'surplus_principal';  //剩余本金
    protected $account_field_surplus_interest       = 'surplus_interest';   //剩余利息
    protected $account_field_surplus_contract       = 'surplus_contract';   //剩余违约金
    protected $account_field_surplus_overdue        = 'surplus_overdue';    //剩余逾期费用
    protected $account_field_continue_num           = 'continue_num';       //续贷次数
    protected $account_field_continue_periods_num   = 'continue_periods_num';//续贷期数之和
    protected $account_field_is_settle              = 'is_settle';          //是否结清
    protected $account_field_current_periods        = 'current_periods';    //当前期数
    protected $account_field_next_loan_date         = 'next_loan_date';     //下期还款时间
    protected $account_field_create_user            = 'create_user';        //操作人
    protected $account_field_create_date            = 'create_date';        //操作时间
}