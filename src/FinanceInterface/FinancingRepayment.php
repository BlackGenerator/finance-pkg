<?php
/**
 * 融资还款接口
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/13
 * Time: 16:25
 */
namespace Finance\FinanceInterface;
/**
 * Interface FinancingRepayment
 * @package Finance\FinanceInterface
 * 首期收费->判断是否是续贷->判断是否是最后一期->判断提交数据->根据融资信息还款->返回还款结果
 */
interface FinancingRepayment
{
    /**
     * 首期收费
     * @return mixed
     */
    public function financingCharge();

    /**
     * 检查收费数据
     * @return mixed
     */
    public function checkChargeInput();
    /**
     * 还款
     * @return mixed
     */
    public function financingRepayment();

    /**
     * 检查上传数据
     * @return mixed
     */
    public function checkInput();

    /**
     * 查看是否是续贷
     * @return mixed
     */
    public function is_continue();

    /**
     * 是否是最后一期
     * @return mixed
     */
    public function is_last();

    /**
     * 查看当前是否已经结清
     * @return mixed
     */
    public function is_settle();

    /**
     * 等本等息还款
     * @return mixed
     */
    public function equalsPrincipal();

    /**
     * 先息后本还款
     * @return mixed
     */
    public function beforeInterest();

    /**
     * 一次结清
     * @return mixed
     */
    public function forceSettle();

    /**
     * 续贷
     * @return mixed
     */
    public function continueLoan();

    /**
     * 检查续贷资格
     * @return mixed
     */
    public function checkContinueLoanCondition();

    /**
     * 检查续贷提交数据
     * @return mixed
     */
    public function checkContinueLoanInput();

    /**
     * 结清再贷
     * @return mixed
     */
    public function settleAgain();
    /**
     * 保留方法
     * @return mixed
     */
    public function fill();
}