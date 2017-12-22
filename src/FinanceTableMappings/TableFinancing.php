<?php
namespace Finance\FinanceTableMappings;
/**
 * 融资进件信息表
 * Created by PhpStorm.
 * User: phper
 * Date: 2017/12/21
 * Time: 15:38
 */
trait TableFinancing
{
    protected $financing_field_id                    = 'id';                        //融资进件信息表id
    protected $financing_field_order_id              = 'order_id';                 //客户贷款订单信息表id
    protected $financing_field_financing_obj        = 'financing_obj';            //融资对象
    protected $financing_field_financing_type       = 'financing_type';           //融资类型
    protected $financing_field_financing_date       = 'financing_date';           //融资时间
    protected $financing_field_financing_amount     = 'financing_amount';        //融资金额
    protected $financing_field_financing_periods    = 'financing_periods';       //融资期数
    protected $financing_field_financing_interest   = 'financing_interest';      //融资利息
    protected $financing_field_financing_proportion = 'financing_proportion';   //融资比例
    protected $financing_field_is_return              = 'is_return';               //融资比例
    protected $financing_field_financing_remark      = 'financing_remark';       //融资备注
    protected $financing_field_create_user            = 'create_user';            //操作人
    protected $financing_field_create_date            = 'create_date';            //操作时间
}