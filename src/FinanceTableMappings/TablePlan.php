<?php
/**
 * 海创客户贷款方案表
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/7
 * Time: 15:52
 */
namespace Finance\FinanceTableMappings;

trait TablePlan
{
    protected $plan_field_id                  = 'id';       //方案id
    protected $plan_field_type                = 'type';     //还款类型
    protected $plan_field_interest            = 'interest';   //利息
    protected $plan_field_periods             = 'periods ';   //期数
    protected $plan_field_overdue_rate        = 'overdue_rate';   //逾期率（0.8%）
    protected $plan_field_Liquidated          = 'Liquidated';   //违约金（0.8%）
    protected $plan_field_plan_status         = 'plan_status ';   //方案状态（默认为1使用，0未激活）
    protected $plan_field_is_continue         = 'is_continue';   //是否续贷（默认为0不是，1是续贷）

}