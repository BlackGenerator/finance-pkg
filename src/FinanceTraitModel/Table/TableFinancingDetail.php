<?php
/**
 * 融资当前详情表
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/13
 * Time: 17:25
 */
namespace  Finance\FinanceTraitModel\Table;
/**
 * 融资信息是根据客户贷款信息得出 ，客户贷款信息乘以贷款比例得到客户贷款金额，类型、利息、期数、时间保持一致。
 * Trait TableFinancingDetail
 * @package Finance\FinanceTraitModel
 */
trait TableFinancingDetail
{
    protected $detail_field_financing_id                 = 'financing_id';        //融资id
    protected $detail_field_apply_id                     = 'apply_id';            //融资申请表id
    protected $detail_field_financing_obj                = 'financing_obj';       //融资对象(前进所，向日葵)
    protected $detail_field_financing_proportion         = 'financing_proportion';//融资比例
    protected $detail_field_financing_amount             = 'financing_amount';    //融资金额
    protected $detail_field_financing_interest           = 'financing_interest';  //融资利息
    protected $detail_field_financing_periods            = 'financing_periods';   //融资期数
    protected $detail_field_financing_date               = 'financing_date';      //融资开始时间
    protected $detail_field_financing_type               = 'financing_type';      //融资类型(等本等息，信息后本)
    protected $detail_field_financing_remark             = 'financing_remark';    //融资备注
    protected $detail_field_plan_id                      = 'plan_id';             //融资方案id

    protected $detail_field_remain_total                 = 'remain_total';        //剩余未还金额总计
    protected $detail_field_remain_principal             = 'remain_principal';    //剩余本金
    protected $detail_field_remain_interest              = 'remain_interest';     //剩余利息
    protected $detail_field_remain_contract              = 'remain_contract';     //剩余违约金
    protected $detail_field_remain_overdue               = 'remain_overdue';      //剩余逾期费用

    protected $detail_field_current_periods              = 'current_periods';     //当前期数
    protected $detail_field_next_periods                 = 'next_periods';        //下期期数
    protected $detail_field_next_date                    = 'next_date';           //下期还款时间
    protected $detail_field_settle_status                = 'settle_status';       //结清状态
    protected $detail_field_charge_status                = 'charge_status';       //首期收费状态

    protected $detail_field_is_continue                  = 'is_continue';         //当前是否续贷
    protected $detail_field_continue_count               = 'continue_count';      //当前续贷次数


    protected $detail_field_create_date                  = 'create_date';         //操作时间
    protected $detail_field_create_user                  = 'create_user';         //操作人
}