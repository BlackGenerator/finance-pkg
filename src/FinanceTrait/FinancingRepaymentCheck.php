<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/14
 * Time: 15:32
 */
namespace Finance\FinanceTrait;

trait FinancingRepaymentCheck
{
    public function checkSettle()
    {
        if($this->account_mod[$this->account_status] == '2'){
            return false;
        }else{
            return true;
        }
    }
}