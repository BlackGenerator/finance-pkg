<?php
/**
 * 保存并返回借款方贷款信息
 * User: Administrator
 * Date: 2017/12/5
 * Time: 16:47
 */
namespace Finance\FinanceTraitModel;

trait LoanApplySave
{
    /**推送贷款申请
     * @return mixed
     */
    public function pushLoanApply()
    {
        return $this->clientStatus->where([$this->status_field_product_id, '=', $this->input_data[$this->input_product_id]])
            ->save($this->status_field_apply_sts, '=', 1);
    }
    /**
     * @return mixed
     * 新增一条贷款记录
     */
    public function insertOrder()
    {
        $data = $this->input_data;
        unset($data[$this->input_product_id]);
        unset($data[$this->input_plan_id]);
        foreach($data as $k=>$v){
            $this->clientOrder->$k = $v;
        }
        if ($result = $this->clientOrder->save()) {
            return $result;
        }
        return null;
    }
    /**
     * 获取贷款结果
     * @param mixed
     * @return mixed
     */
    public function getLoanResult()
    {
        return true;//return $this->input_data;
    }
}