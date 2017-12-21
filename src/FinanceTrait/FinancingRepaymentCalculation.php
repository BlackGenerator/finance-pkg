<?php
/**
 * 保存并返回借款方贷款信息
 * User: Administrator
 * Date: 2017/12/5
 * Time: 16:47
 */
namespace Finance\FinanceTrait;

use Finance\Util\Date;
use Finance\Util\Repayment;

trait FinancingRepaymentCalculation
{
    /**
     * @param array $data
     * @return bool
     * 计算金额
     */
    public function checkout(array $data){
        //判断当前用户是否续贷，续贷就取出续贷表未结清的数据，否则就使用订单表的数据
        //根据用户贷款的信息，到金额计算取出用户应该还款的详细信息
        $date = new Date();
        $financing = new Repayment($date);
        if($this->order_mod[$this->order_field_order_type] == '等本等息'){
            $arr = $financing->getEqualPrincipal($this->order_mod[$this->order_field_order_amount],$this->order_mod[$this->order_field_order_interest],$this->order_mod[$this->order_field_order_periods],$this->order_mod[$this->order_field_order_date]);
        }elseif($this->order_mod[$this->order_field_order_type] == '先息后本'){
            $amount = $this->order_mod[$this->order_field_order_amount];                  //订单金额
            $interest = $this->order_mod[$this->order_field_order_interest];              //订单利息
            $periods = $this->order_mod[$this->order_field_order_periods];                 //订单期数
            $date = $this->order_mod[$this->order_field_order_date];                       //订单时间
            //判断当前用户订单是否续贷，如果续贷此时不为0则续贷
            if($this->account_mod && $this->account_mod[$this->account_continue_num] != '0'){
                //根据续贷的次数num和订单order_id找出符合条件的续贷订单
                $continue_id = $this->continueModel->where("$this->continue_field_order_id", $data[$this->input_order_id])->max("$this->continue_field_id");
                $continue_res = $this->continueModel->findOrFail($continue_id);
                $amount = $continue_res[$this->continue_field_continue_amount];             //续贷金额
                $interest = $continue_res[$this->continue_field_continue_interest];         //续贷利息
                $periods = $continue_res[$this->continue_field_continue_periods];            //续贷期数
                $date =  $continue_res[$this->continue_field_continue_date];                 //续贷时间
            }
            $arr = $financing->getBeforeInterest($amount,$interest,$periods,$date);
        }elseif($this->order_mod[$this->order_field_order_type] == '等额本息') {             //等额本息根据用户所还的本金计算用户剩余应还的金额
            $amount = $this->order_mod[$this->order_field_order_amount];
            $info = array(
                $this->order_mod[$this->order_field_principal_one],
                $this->order_mod[$this->order_field_principal_two],
                $this->order_mod[$this->order_field_principal_three],
                $this->order_mod[$this->order_field_principal_four],
                $this->order_mod[$this->order_field_principal_five],
                $this->order_mod[$this->order_field_principal_six],
            );
            $arr_result = $this->averageCapitalPlusInterest($amount,$this->account_mod[$this->account_current_nper] + 1,$this->order_mod[$this->order_field_order_interest],$info);
            //计算用户应还剩余总金额
            $arr = $arr_result['principal'] + $arr_result['interest'];
        }
        return $arr;
    }

    /**
     * @param  $amount
     * @param  $nper
     * @param  $interest
     * @param array $info
     * @return mixed
     * 等额本息金额计算
     */
    public function averageCapitalPlusInterest($amount,$nper,$interest,array $info)
    {
        $arr['interest'] = 0;
        $money = 0;
        foreach($info as $key=>$value){
            //$arr['interest'] += $amount * $interest /100;
            if($nper == ($key+1)){
                $money = $value;
                $amounts = $amount;
                //$amount = $amounts -$value;
            }else{
                $amount -= $value;
            }
        }
        $arr['principal'] = $money;
        if($nper == $this->order_mod[$this->order_field_order_periods]){
            $arr['interest'] = 0;
        }else{
            $arr['interest'] = sprintf('%.2f',$amounts * $interest /100);
        }
        return $arr;
    }

    /**
     * @param $res
     * @param array $data
     * @return mixed
     * 当期未还清利息、本金计算
     */
    public function surplusTotal($res ,array $data)
    {
        if(is_array($res)){
            //等本等息、先息后本
            $arr['interest']  = $res[$this->account_mod[$this->account_current_nper] +1]['should_interest'] - $data[$this->input_interest];     //剩余总利息
            $arr['principal']  = $res[$this->account_mod[$this->account_current_nper] +1]['should_money'] - $data[$this->input_principal];     //剩余总本金
        }else{
            //等额本息计算
            $info = array(
                $this->order_mod[$this->order_field_principal_one],
                $this->order_mod[$this->order_field_principal_one],
                $this->order_mod[$this->order_field_principal_two],
                $this->order_mod[$this->order_field_principal_three],
                $this->order_mod[$this->order_field_principal_four],
                $this->order_mod[$this->order_field_principal_five],
                $this->order_mod[$this->order_field_principal_six],
            );
            $result = $this->averageCapitalPlusInterest($this->order_mod[$this->order_field_order_amount],$this->account_mod[$this->account_current_nper] + 1,$this->order_mod[$this->order_field_order_interest],$info);     //剩余总利息
            $arr['interest'] = $result['interest'] - $data[$this->input_interest];
            $arr['principal'] = $result['principal'] - $data[$this->input_principal];
        }
        return $arr;
    }

    //获取当前用户的贷款的期数
    public function loanNper()
    {
        //判断当前用户订单是否续贷，如果续贷此时不为0则续贷
        if($this->account_mod[$this->account_continue_num] != '0') {
            //根据续贷的次数num和订单order_id找出符合条件的续贷订单
            $continue_id = $this->continueModel->where("$this->continue_field_order_id", $this->input[$this->input_order_id])->max("$this->continue_field_id");
            $continue_res = $this->continueModel->findOrFail($continue_id);
            $periods = $continue_res[$this->continue_field_continue_periods];
        }else{
            //订单order表的期数
            $periods = $this->order_mod[$this->order_field_order_periods];
        }
        return $periods;
    }
}