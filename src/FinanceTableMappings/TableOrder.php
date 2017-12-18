<?php
/**
 * 客户贷款订单表
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/7
 * Time: 15:51
 */
namespace Finance\FinanceTableMappings;

trait TableOrder
{
    protected $order_field_id                  = 'id';       //贷款订单id
    protected $order_field_user_id             = 'user_id';   //用户id
    protected $order_field_order_amount        = 'order_amount';   //贷款金额
    protected $order_field_order_type          = 'order_type';   //贷款类型
    protected $order_field_order_interest      = 'order_interest';   //贷款利息
    protected $order_field_order_periods       = 'order_periods';   //贷款期数
    protected $order_field_order_date       = 'order_periods';   //贷款期数
    protected $order_field_plan_id             = 'order_date';   //贷款时间
    protected $order_field_is_continue         = 'is_continue';   //是否续贷

}