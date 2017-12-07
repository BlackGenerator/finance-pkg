<?php
/**
 * 检查上传客户贷款数据
 * User: Administrator
 * Date: 2017/12/5
 * Time: 16:46
 */
namespace Finance\FinanceTraitModel;

trait LoanApplyCheckInput
{
    /**
     * 获取客户信息,id查询是否有结果
     * @return mixed
     */
    public function getClientInfo()
    {

        return $this->clientModel->find($this->input_user_id);
    }
    /**
     * 检查提交数据是否合法
     * @return mixed
     */
    public function checkInput()
    {
        if($this->input_data && $this->input_data[$this->input_user_id] &&
            $this->input_data[$this->input_plan_id]){
            if($this->input_data[$this->input_order_amount] && $this->input_data[$this->input_order_interest] &&
                $this->input_data[$this->input_order_periods] && $this->input_data[$this->input_order_type] &&
                $this->input_data[$this->input_order_date]){
                return true;
            }
            return false;
        }
        return false;
    }

}