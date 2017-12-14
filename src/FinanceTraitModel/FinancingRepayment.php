<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/14
 * Time: 15:29
 */
namespace Finance\FinanceTraitModel;

trait FinancingRepayment
{
    /**
     * 还款
     * @return mixed
     */
    public function financingRepayment()
    {
        // TODO: Implement financingRepayment() method.
    }


    /**
     * 查看是否是续贷
     * @return mixed
     */
    public function is_continue()
    {
        // TODO: Implement is_continue() method.
    }

    /**
     * 是否是最后一期
     * @return mixed
     */
    public function is_last()
    {
        // TODO: Implement is_last() method.
    }

    /**
     * 查看当前是否已经结清
     * @return mixed
     */
    public function is_settle()
    {
        // TODO: Implement is_settle() method.
    }

    /**
     * 等本等息还款
     * @return mixed
     */
    public function equalsPrincipal()
    {
        // TODO: Implement equalsPrincipal() method.
    }

    /**
     * 先息后本还款
     * @return mixed
     */
    public function beforeInterest()
    {
        // TODO: Implement beforeInterest() method.
    }
}