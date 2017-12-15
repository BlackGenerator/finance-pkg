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

            if ($this->insertOrder() && $this->pushLoanApply() && $this->insertAccount()) {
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

    /**
     * 生成一条贷款详情表记录
     * @param void
     * @return bool
     */
    public function insertAccount()
    {
        /*$data = $this->input_data;
        unset($data[$this->input_product_id]);
        unset($data[$this->input_plan_id]);
        unset($data[$this->input_is_continue]);
        foreach($data as $k=>$v){
            $this->clientOrder->$k = $v;
        }
        if ($this->clientOrder->save() === true) {
            return true;
        }
        return false;*/
        return true;
    }
}