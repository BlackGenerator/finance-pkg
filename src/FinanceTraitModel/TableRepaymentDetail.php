<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/7
 * Time: 15:52
 */
namespace Finance\FinanceTraitModel;

trait TableRepaymentDetail
{
    protected $detail_field_id                      = 'id';               //方案id
    protected $detail_field_status                  = 'status';          //还款状态
    protected $detail_field_current_nper           = 'current_nper';   //当期还款期数
    protected $detail_field_order_id                = 'order_id ';      //订单id
    protected $detail_field_client_id               = 'client_id';      //客户id
    protected $detail_field_user_id                  = 'user_id';        //操作人id

}