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
        if ($result) {

            return true;
        }
        return false;
    }

}