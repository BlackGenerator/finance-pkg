<?php
/**
 * 检查借款方提交方案
 * User: Administrator
 * Date: 2017/12/5
 * Time: 16:41
 */
namespace  Finance\FinanceTraitModel;

trait LoanApplyCheckPlan
{

    /**
     * 获取客户贷款方案并对比,如果没问题然后新增
     * @return mixed
     */
    public function getClientLoanPlan()
    {
        if ($this->equalPlan()) {
            if ($insert_data =  $this->insertOrder()) {
                return $this->getLoanResult($insert_data);
            }
            return false;
        }
        return false;
    }

    /**
     * @return mixed
     * 对比上传方案是否正确
     */
    public function equalPlan()
    {
        $result = $this->serverPlan->findOrFail($this->input_data[$this->input_plan_id]);
        if ($result[$this->plan_field_type] == $this->input_data[$this->input_order_type] &&
            $result[$this->plan_field_periods] == $this->input_data[$this->input_order_periods] &&
            $result[$this->plan_field_interest] == $this->input_data[$this->input_order_interest] &&
//            $result[$this->plan_field_overdue_rate] == $this->input_data[$this->input_overdue_rate] &&
//            $result[$this->plan_field_Liquidated] == $this->input_data[$this->input_Liquidated] &&
            $result[$this->plan_field_is_continue] == $this->input_data[$this->input_is_continue]) {
            return true;
        }
        return false;
    }

}