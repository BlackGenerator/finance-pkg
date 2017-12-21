<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/14
 * Time: 15:41
 */
namespace Finance\FinanceTraitModel\FinancingRepayment;

trait FinancingRepaymentCharge
{
    /**
     * 首期收费
     * @return mixed
     */
    public function financingCharge()
    {
        // TODO: Implement financingCharge() method.
        $updateDetail['current_periods'] = 0;
        if ($this->input_data[$this->input_interest]){
            //如果首期收费数组存在首期利息字段
            //$updateDetai
        }
    }
}