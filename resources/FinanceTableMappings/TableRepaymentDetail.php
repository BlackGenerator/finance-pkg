<?php
/**
 * 客户当前账户详情表
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/7
 * Time: 15:52
 */
namespace Finance\FinanceTableMappings;
use App\Models\RepaymentDetail;
trait TableRepaymentDetail
{
    protected $detail_id                 = 'id';         //方案id
    protected $detail_type               = 'type';      //还款类型
    protected $detail_current_periods    = 'current_periods';  //当前期数
    protected $detail_money              = 'money';     //金额
    protected $detail_comment            = 'comment';    //说明
    protected $detail_reason             = 'money_reason';     //备注
    protected $detail_date               = 'money_date';        //用户还款时间
    protected $detail_order_id           = 'order_id'; //用户id
    protected $detail_create_user            = 'create_user';   //操作人id
    protected $detail_create_date        = 'create_date';   //操作时间
}