<?php
/**
 * 客户还款流水表
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/7
 * Time: 15:52
 */
namespace Finance\FinanceTableMappings;

trait TableRepaymentAccount
{
    protected $account_id                              = 'id';                    //id
    protected $account_order_id                       = 'order_id';             //订单id
    protected $account_residual_principal            = 'surplus_principal';   //剩余总本金
    protected $account_residual_interest             = 'surplus_interest';   //剩余总利息
    protected $account_residual_contract             = 'surplus_contract';  //剩余违约金
    protected $account_residual_overdue              = 'surplus_overdue';    //剩余逾期费
    protected $account_continue_num                   = 'continue_num';       //续贷次数
    protected $account_continue_periods_num          = 'continue_periods_num';    //续贷期数之和
    protected $account_status                          = 'is_settle';                //是否结清
    protected $account_current_nper                   = 'current_periods';         //当前期数
    protected $account_next_time                      = 'next_loan_date';          //下期还款时间
    protected $account_create_user                    = 'create_user';          //操作人
    protected $account_create_date                    = 'create_date';          //操作时间

    /**
     * @param $res
     * @return bool
     * 最后一期还款
     */
    public function lastNper()
    {
        $data = $this->input;
        $this->account_mod[$this->account_order_id] = $data[$this->input_order_id];                    //订单id
        $this->account_mod[$this->account_residual_principal] = 0;                                     //剩余总本金
        $this->account_mod[$this->account_residual_interest] = 0;                                      //剩余总利息
        $this->account_mod[$this->account_residual_contract] = 0;                                       //剩余违约金
        //$this->account_mod[$this->account_orvedue - $data[$this->input_renege]
        $this->account_mod[$this->account_residual_overdue] = 0;                                        //剩余逾期费
        //$this->account_mod[$this->account_orvedue - $data[$this->input_overdue]
        $this->account_mod[$this->account_status] = '2';                                                  //当期还款状态
        $this->account_mod[$this->account_current_nper] = '0';                                           //当前期数
        $this->account_mod[$this->account_next_time] = '0';                                               //下期还款时间
        $this->account_mod[$this->account_create_user ] = $this->user_id;                                //操作人
        $this->account_mod[$this->account_create_date  ] = time();                                        //操作时间
        return $this->account_mod->save();
    }

    /**
     * @param $res
     * @return bool
     * 正常还款
     */
    public function repayment($arr)
    {
        $data = $this->input;
        $this->account_mod[$this->account_order_id] = $data[$this->input_order_id];                                                                     //订单id
        $this->account_mod[$this->account_residual_principal] = $this->account_mod[$this->account_residual_principal] + $arr['principal'];       //剩余总本金
        $this->account_mod[$this->account_residual_interest] =  $this->account_mod[$this->account_residual_interest] + $arr['interest'];         //剩余总利息
        $this->account_mod[$this->account_residual_contract] = $this->account_mod[$this->account_residual_contract] + (isset($data[$this->input_renege]) ? $data[$this->input_renege] : 0); //剩余违约金
        $this->account_mod[$this->account_residual_overdue] = $this->account_mod[$this->account_residual_overdue ] + (isset($data[$this->input_overdue]) ? $data[$this->input_overdue] : 0); //剩余逾期费
        $this->account_mod[$this->account_status] = '1';                                                                                      //当期还款状态
        $this->account_mod[$this->account_current_nper] = $this->account_mod[$this->account_current_nper] + 1;                            //当前期数
        $this->account_mod[$this->account_next_time] = $this->date->getNextAddMonth($this->account_mod[$this->account_next_time],+1);     //下期还款时间
        $this->account_mod[$this->account_create_user ] = $this->user_id;                                                                     //操作人
        $this->account_mod[$this->account_create_date  ] = time();                                                                             //操作时间
        return $this->account_mod->save();
    }
}