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
    protected $order_field_id                  = 'id';              //贷款订单id
    protected $order_field_user_id             = 'user_id';         //用户id
    protected $order_field_order_amount        = 'order_amount';    //贷款金额
    protected $order_field_order_type          = 'order_type';       //贷款类型
    protected $order_field_order_interest      = 'order_interest';   //贷款利息
    protected $order_field_order_periods       = 'order_periods';   //贷款期数
    protected $order_field_order_date          = 'order_date';      //贷款时间
    protected $order_field_plan_id             = 'plan_id';         //贷款方案id
    protected $order_field_principal_one       = 'principal_one';   //等额本息第一期还款金额
    protected $order_field_principal_two       = 'principal_two';    //等额本息第二期还款金额
    protected $order_field_principal_three     = 'principal_three';  //等额本息第三期还款金额
    protected $order_field_principal_four      = 'principal_four';  //等额本息第四期还款金额
    protected $order_field_principal_five      = 'principal_five';  //等额本息第五期还款金额
    protected $order_field_principal_six       = 'principal_six';   //等额本息第六期还款金额
    protected $order_field_create_user         = 'create_user';     //操作人
    protected $order_field_create_date         = 'create_date';     //操作时间
}