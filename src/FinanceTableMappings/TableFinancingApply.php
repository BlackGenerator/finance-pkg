<?php
/**
 * 融资申请信息表
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/14
 * Time: 11:19
 */
namespace Finance\FinanceTableMappings;

trait TableFinancingApply
{
    protected $apply_field_apply_id                = 'apply_id';         //融资申请id
    protected $apply_field_order_id                = 'order_id';         //客户贷款订单id
    protected $apply_field_user_id                 = 'user_id';          //客户id
    protected $apply_field_apply_type              = 'apply_type';       //融资申请类型
    protected $apply_field_apply_amount            = 'apply_amount';     //融资申请本金
    protected $apply_field_apply_interest          = 'apply_interest';   //融资申请利息
    protected $apply_field_apply_periods           = 'apply_periods';    //融资申请期数
    protected $apply_field_apply_date              = 'apply_date';       //融资申请时间
    protected $apply_field_plan_id                 = 'plan_id';          //方案id
    protected $apply_field_apply_remark            = 'apply_remark';     //融资申请备注

    protected $apply_field_into_time               = 'into_time';         //方案id
    protected $apply_field_money_back_time         = 'money_back_time';   //方案id
    protected $apply_field_into_user               = 'into_user';         //进件操作人
    protected $apply_field_money_back_user         = 'money_back_user';   //回款操作人
    protected $apply_field_fail_reason             = 'fail_reason';       //失败原因

    protected $apply_field_create_user             = 'create_user';        //操作人
    protected $apply_field_create_date             = 'create_date';        //操作日期
}