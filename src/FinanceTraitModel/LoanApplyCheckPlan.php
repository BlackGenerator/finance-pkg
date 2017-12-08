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
            //检查提交数据。检查是否存在客户，检查是否存在客户状态表信息，更新客户状态。
            if(count($this->getClientInfo())<1 || count($this->getClientStatus())<1 ||
            $this->checkInput() === false){
                return false;
            }
            if ($this->insertOrder() === true && $this->pushLoanApply() === true) {
                return $this->getLoanResult();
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