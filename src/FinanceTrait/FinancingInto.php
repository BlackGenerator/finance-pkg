<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/14
 * Time: 15:35
 */
namespace Finance\FinanceTrait;

trait FinancingInto
{
    /**
     * @param array $data
     * 融资进件
     */
    public function intoPieces()
    {
        $this->financingModel[$this->financing_field_order_id]              = $this->input[$this->input_order_id];                     //贷款订单id
        $this->financingModel[$this->financing_field_financing_amount]     = $this->input[$this->input_amount];                       //融资金额
        $this->financingModel[$this->financing_field_financing_interest]   = $this->input[$this->input_interest];                    //融资利息
        $this->financingModel[$this->financing_field_financing_obj]         = $this->input[$this->input_financing_obj];              //融资对象
        $this->financingModel[$this->financing_field_financing_type]        = $this->input[$this->input_financing_type];             //融资方式
        $this->financingModel[$this->financing_field_financing_date]        = $this->input[$this->input_financing_date];             //融资时间
        $this->financingModel[$this->financing_field_financing_periods]     = $this->input[$this->input_periods];                    //融资期数
        $this->financingModel[$this->financing_field_financing_proportion]  = $this->input[$this->input_financing_proportion];     //融资比例
        $this->financingModel[$this->financing_field_financing_remark]       = $this->input[$this->input_financing_remark];        //融资备注
        $this->financingModel[$this->is_return]                                 = '0';                                                    //是否回款
        $this->financingModel[$this->financing_field_create_user]             = $this->user_id;                                        //操作人id
        $this->financingModel[$this->financing_field_create_date]             = time();                                                //操作时间
        return $this->financingModel->save();
    }
}