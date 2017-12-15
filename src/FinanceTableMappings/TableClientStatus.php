<?php
/**
 * 客户当前流程状态控制表
 * 类字段映射文件
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/7
 * Time: 15:52
 */
namespace Finance\FinanceTableMappings;

trait TableClientStatus
{
    protected $status_field_id                  = 'id';       // id
    protected $status_field_user_id             = 'user_id';   //用户id
    protected $status_field_product_id          = 'product_id';   //交易编号id（海创用车辆id代替）
    protected $status_field_order_id            = 'order_id ';   //贷款信息表id
    protected $status_field_content_sts         = 'content_sts';   //基本信息录入状态
    protected $status_field_qualification_sts   = 'qualification_sts';   //资质审核状态
    protected $status_field_car_sts             = 'car_sts ';   //车辆信息录入状态
    protected $status_field_risk_sts            = 'apply_sts';   //风控状态
    protected $status_field_apply_sts           = 'apply_sts';   //贷款申请处理状态
    protected $status_field_contract_sts        = 'contract_sts';   //合同签订状态
    protected $status_field_order_sts           = 'order_sts';   //贷款信息录入状态
}