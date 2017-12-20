<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/19
 * Time: 17:25
 */

namespace Finance\FinanceTraitModel\Order;


trait LoanOrder
{
    public $loanAmount = [];
    public $loanNper =[];
    public $loanDate = [];
    /**
     * 获取贷款金额
     * @return mixed
     */
    public function getLoanAmount()
    {
        return $this->loanAmount;
    }

    /**
     * 获取贷款期数
     * @return mixed
     */
    public function getLoanNper()
    {
        return $this->loanNper;
    }

    /**
     * 获取贷款时间
     * @return mixed
     */
    public function getLoanDate()
    {
        return $this->loanDate;
    }

}