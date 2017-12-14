<?php
/**
 * 融资流水还款详情表
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/13
 * Time: 17:25
 */
namespace Finance\FinanceTraitModel\Table;

trait TableFinancingRepayment
{
    /**
     * 融资费用：通道费，已交保证金，额外费用
     * 两个字段，费用，费用说明
     * @var string
     */
    protected $repayment_field_id                    = 'id';             //id
    protected $repayment_field_financing_id          = 'financing_id';   //融资详情表id
    protected $repayment_field_current_periods       = 'current_periods';//当前期数
    protected $repayment_field_money                 = 'money';          //费用
    protected $repayment_field_comment               = 'comment';        //费用说明
    protected $repayment_field_money_reason          = 'money_reason';   //费用说明
    protected $repayment_field_create_user           = 'create_user';      //操作人
    protected $repayment_field_create_date           = 'create_date';      //操作时间
}