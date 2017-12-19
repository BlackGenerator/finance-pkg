<?php
/**
 * 客户贷款订单表
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/7
 * Time: 15:51
 */
namespace Finance\FinanceTableMappings;

trait TableRepaymentContinueOrder
{
    protected $continue_field_id                  = 'id';              //续贷id
    protected $continue_field_order_id            = 'order_id';       //贷款订单id
    protected $continue_field_user_id             = 'user_id';        //用户id
    protected $continue_field_continue_amount    = 'continue_amount';    //续款金额
    protected $continue_field_continue_type      = 'continue_type';       //贷款类型
    protected $continue_field_continue_interest  = 'continue_interest';  //续款利息
    protected $continue_field_continue_periods   = 'continue_periods';   //续款期数
    protected $continue_field_continue_date       = 'continue_date';       //续款时间
    protected $continue_field_plan_id              = 'plan_id';             //续款方案id
    protected $continue_field_create_user         = 'create_user';         //操作人
    protected $continue_field_create_date         = 'create_date';         //操作时间
}