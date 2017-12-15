<?php
/**
 * 客户详情表
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/7
 * Time: 15:52
 */
namespace Finance\FinanceTableMappings;

trait TableClient
{
    protected $status_field_id                  = 'id';       //用户id
    protected $status_field_name                = 'name';    //姓名
    protected $status_field_age                 = 'age';     //年龄
    protected $status_field_phone               = 'phone ';   //手机号
    protected $status_field_id_number           = 'id_number';   //身份证
    protected $status_field_address             = 'address';   //住址
    protected $status_field_career              = 'career ';   //职业

}