<?php
/**
 * 保存并返回借款方贷款信息
 * User: Administrator
 * Date: 2017/12/5
 * Time: 16:47
 */
namespace Finance\FinanceTrait;

trait LoanApplySave
{
    /**推送贷款申请
     * @return mixed
     */
    public function pushLoanApply()
    {
       /* return  $this->clientStatus->where([$this->status_field_product_id=>$this->input_data[$this->input_product_id]])
            ->update([$this->status_field_apply_sts=>'1']);*/
        return true;
    }
    /**
     * @return mixed
     * 新增一条贷款记录
     */
    public function insertOrder()
    {

        return true;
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