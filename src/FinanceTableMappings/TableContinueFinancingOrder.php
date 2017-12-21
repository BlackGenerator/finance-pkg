<?php
/**
 * 融资续贷订单表
 * Created by PhpStorm.
 * User: phper
 * Date: 2017/12/21
 * Time: 15:39
 */
trait TableContinueFinancingOrder
{
    protected $continue_field_id                = 'id';             //融资续贷订单表id
    protected $continue_field_order_id          = 'order_id';       //融资order表id
    protected $continue_field_continue_amount   = 'continue_amount'; //续贷金额
    protected $continue_field_continue_type     = 'continue_type';  //续贷还款类型
    protected $continue_field_continue_date     = 'continue_date';  //续贷时间
    protected $continue_field_continue_interest = 'continue_interest';//续贷利息
    protected $continue_field_continue_periods  = 'continue_periods';//续贷期数
    protected $continue_field_plan_id           = 'plan_id';        //续贷方案ID
    protected $continue_field_create_user       = 'create_user';    //操作人
    protected $continue_field_create_date       = 'create_date';    //操作时间
}