<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/7
 * Time: 15:52
 */
namespace Finance\FinanceTraitModel;

trait TableContinue
{
    protected $continue_field_id                      = 'id';                     //续贷id
    protected $continue_field_order_id               = 'order_id';              //订单id
    protected $continue_field_date                    = 'continue_date';        //续贷时间
    protected $continue_field_amount                  = 'continue_amount ';     //续贷金额
    protected $continue_field_interest                = 'continue_interest';    //续贷利息
    protected $continue_field_statu                   = 'statu';                  //续贷状态
    protected $continue_field_client_id               = 'client_id';              //用户id
    protected $continue_field_user_id                 = 'user_id';               //操作人id

    /*向续贷表添加一条记录
     * param array $data
     * return bool
     */
    public function createContinue(array $data)
    {
        $continue_arr = array(
            "$this->continue_field_order_id"   => $data['order_id'],   //订单id
            "$this->continue_field_date"        => $data['continue_date'],       //续贷时间
            "$this->continue_field_amount"     => $data['continue_amount'],      //续贷金额
            "$this->continue_field_interest"   => $data['continue_interest'],   //续贷利息
            "$this->continue_field_statu"       => $data['continue_statu'],      //续贷状态
            "$this->continue_field_client_id"  => $data['continue_client_id'],  //用户id
            "$this->continue_field_user_id"     => $data['continue_user_id'],    //操作人id
        );
        return $continue_res =$this->continueModel->create($continue_arr);
    }
}