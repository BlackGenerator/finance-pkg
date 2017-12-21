<?php
/**
 * 融资还款流水表
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/13
 * Time: 17:25
 */
namespace  Finance\FinanceTableMappings;
/**
 * 融资信息是根据客户贷款信息得出 ，客户贷款信息乘以贷款比例得到客户贷款金额，类型、利息、期数、时间保持一致。
 * Trait TableFinancingDetail
 * @package Finance\FinanceTraitModel
 */
trait TableFinancingDetail
{
    protected $detail_field_id                 = 'id';              //融资还款流水表id
    protected $detail_field_type               = 'type';            //还款类型
    protected $detail_field_order_id           = 'order_id';        //融资订单表id
    protected $detail_field_current_periods    = 'current_periods'; //当前期数
    protected $detail_field_money              = 'money';           //金额
    protected $detail_field_comment            = 'comment';         //金额说明
    protected $detail_field_money_reason       = 'money_reason';    //金额备注
    protected $detail_field_money_date         = 'money_date';      //还款时间
    protected $detail_field_create_date        = 'create_date';     //操作时间
    protected $detail_field_create_user        = 'create_user';     //操作人
}