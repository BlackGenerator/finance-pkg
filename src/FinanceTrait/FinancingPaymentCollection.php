<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/14
 * Time: 15:35
 */
namespace Finance\FinanceTrait;

trait FinancingPaymentCollection
{
    /**
     * @param array $data
     * 融资回款
     */

    public function backMoney()
    {
        //更新financing表的is_return状态
        $this->financing_mod[$this->is_return] = '1';
        $financing_res = $this->financing_mod->save();

        //向financing_order表生成一条记录
        $this->financingOrderModel[$this->order_id] = $this->input[$this->input_order_id];                                 //订单表id
        $this->financingOrderModel[$this->amount] = $this->input[$this->input_amount];                                      //回款金额
        $this->financingOrderModel[$this->interest] = $this->input[$this->input_interest];                                  //回款利息
        $this->financingOrderModel[$this->financing_obj] = $this->input[$this->input_financing_obj];                       //回款对象
        $this->financingOrderModel[$this->financing_type] = $this->input[$this->input_financing_type];                     //回款类型
        $this->financingOrderModel[$this->financing_date] = $this->input[$this->input_financing_date];                     //回款时间
        $this->financingOrderModel[$this->periods] = $this->input[$this->input_periods];                                     //融资期数
        $this->financingOrderModel[$this->financing_proportion] = $this->input[$this->input_financing_proportion];       //融资比例
        $this->financingOrderModel[$this->financing_remark] = $this->input[$this->input_financing_remark];                //回款备注
        $this->financingOrderModel[$this->create_user] = $this->user_id;                                                      //操作人id
        $this->financingOrderModel[$this->create_date] = time();                                                               //操作时间
        $financingOrder_res = $this->financingOrderModel->save();

        //向financing_account表生成一条记录
        $this->financingAccountModel[$this->order_id] = $this->input[$this->input_order_id];
        $this->financingAccountModel[$this->surplus_total] = 0;                                                                //剩余总金额
        $this->financingAccountModel[$this->surplus_principal] = 0;                                                            //剩余总本金
        $this->financingAccountModel[$this->surplus_interest] = 0;                                                             //剩余总利息
        $this->financingAccountModel[$this->surplus_contract] = 0;                                                             //剩余总违约费
        $this->financingAccountModel[$this->surplus_overdue] = 0;                                                              //剩余总逾期费
        $this->financingAccountModel[$this->continue_num] = 0;                                                                  //续贷次数
        $this->financingAccountModel[$this->continue_periods_num] = 0;                                                         //续贷期数之和
        $this->financingAccountModel[$this->is_settle] = '1';                                                                   //是否结清
        $this->financingAccountModel[$this->current_periods] = 0;                                                               //当期期数
        $this->financingAccountModel[$this->next_loan_date] = $this->date->getNextAddMonth($this->input($this->input_financing_date),1); //下期还款时间
        $this->financingAccountModel[$this->create_user] = $this->user_id;                                                      //操作人id
        $this->financingAccountModel[$this->create_date] = time();                                                               //操作时间
        $financingAccount_res = $this->financingAccountModel->save();

        $interest = $this->input[$this->input_amount] * $this->input[$this->input_interest] / 100;                 //计算利息费用
        //向financing_detail表生成一条利息记录
        $this->financingDetailModel[$this->money] = $interest;                                                      //利息费用
        $this->financingDetailModel[$this->detail_type] = '支出';                                                  //费用类型
        $this->financingDetailModel[$this->detail_comment] = '利息';                                               //费用说明
        $this->financingDetailModel[$this->detail_reason]  = '';                                                   //费用备注
        $this->financingDetailModel[$this->detail_order_id] = $this->input[$this->input_order_id];              //融资订单id
        $this->financingDetailModel[$this->detail_date] = $this->input[$this->input_financing_date];            //时间
        $this->financingDetailModel[$this->detail_user_id] = $this->user_id;                                      //操作人id
        $this->financingDetailModel[$this->detail_create_date] = time();                                           //操作时间
        $financingDetai_res = $this->financingDetailModel->save();

        if($financing_res === true && $financingOrder_res === true && $financingAccount_res === true && $financingDetai_res === true){
            return '回款成功';
        }
        return '回款失败';
    }
}