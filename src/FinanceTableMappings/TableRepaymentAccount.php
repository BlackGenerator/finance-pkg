<?php
/**
 * 客户还款流水表
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/7
 * Time: 15:52
 */
namespace Finance\FinanceTableMappings;

trait TableRepaymentAccount
{
    protected $account_id                              = 'id';                    //id
    protected $account_order_id                       = 'order_id';             //订单id
    protected $account_residual_principal            = 'surplus_principal';   //剩余总本金
    protected $account_residual_interest             = 'surplus_interest';   //剩余总利息
    protected $account_residual_contract             = 'surplus_contract';  //剩余违约金
    protected $account_residual_overdue              = 'surplus_overdue';    //剩余逾期费
    protected $account_continue_num                   = 'continue_num';       //续贷次数
    protected $account_continue_periods_num          = 'continue_periods_num';    //续贷期数之和
    protected $account_status                          = 'is_settle';                //是否结清
    protected $account_current_nper                   = 'current_periods';         //当前期数
    protected $account_next_time                      = 'next_loan_date';          //下期还款时间
    protected $account_create_user                    = 'create_user';          //操作人
    protected $account_create_date                    = 'create_date';          //操作时间
}