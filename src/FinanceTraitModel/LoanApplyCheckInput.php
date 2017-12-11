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

        return $this->clientModel->find($this->input_data[$this->input_user_id]);
    }
    /**
     * @return mixed
     * 检查状态表是否存在当前客户信息
     */
    public function getClientStatus(){
        return $this->clientStatus->where([[$this->status_field_product_id, '=', $this->input_data[$this->input_product_id]],
            [$this->status_field_apply_sts, '=', '0']])->get();
    }
    /**
     * 检查提交数据是否合法
     * @return mixed
     */
    public function checkInput()
    {
        /*        if($this->input_data && $this->input_data[$this->input_user_id] &&
                    $this->input_data[$this->input_plan_id] && $this->input_data[$this->input_product_id]){
                    if($this->input_data[$this->input_order_amount] && $this->input_data[$this->input_order_interest] &&
                        $this->input_data[$this->input_order_periods] && $this->input_data[$this->input_order_type] &&
                        $this->input_data[$this->input_order_date]){
                        return true;
                    }
                    return false;
                }
                return false;*/
        $validator = \Validator::make($this->input_data, [
            $this->input_user_id        => 'required|integer|max:50',
            $this->input_product_id     => 'required|integer|min:1',
            $this->input_plan_id        => 'required|integer|min:1',
            $this->input_order_amount   => 'required|integer|min:1000',
            $this->input_order_interest => 'required|string|min:1',
            $this->input_order_type     => 'required|string|max:20',
            $this->input_order_periods  => 'required|integer|min:3|max:36',
            $this->input_order_date     => 'required|date',
            $this->input_is_continue    => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->errorBadRequest($validator);
        }
        return true;
    }

}