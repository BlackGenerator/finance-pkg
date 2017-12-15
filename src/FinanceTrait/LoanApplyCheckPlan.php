<?php
/**
 * 检查借款方提交方案
 * User: Administrator
 * Date: 2017/12/5
 * Time: 16:41
 */
namespace  Finance\FinanceTrait;

trait LoanApplyCheckPlan
{

    /**
     * 获取客户贷款方案并对比,如果没问题然后新增order表记录和account表记录.
     * @return mixed
     */
    public function getClientLoanPlan()
    {
        if ($this->equalPlan()) {

            if ($this->insertOrder() && $this->pushLoanApply() ) {
                return $this->getLoanResult();
            }
            return false;
        }
        return false;
    }

    /**
     * @return mixed
     * 对比上传方案是否正确s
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