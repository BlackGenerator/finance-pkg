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
     * @param array $data
     * @return mixed
     * 对比当期应还金额分析表单数据
     * 不符合返回，再次提交继续检查
     * 确定之后交给方法处理还款
     */
    public function checkout(array $data);

    /**
     * @param Request $request
     * @return mixed
     * 判断是否结清
     * 可以id或者直接调用返回信息
     */
    public function checkSettle();

    /**
     * @param Request $request
     * @return mixed
     * 获取操作人信息
     */
//    public function getExecPeopleInfo();

    /**
     * @param Request $request
     * @return mixed
     * 正常还款
     */
    public function normal();

    /**
     * @param Request $request
     * @return mixed
     * 逾期还款
     */
    public function overdue();

    /**
     * @param Request $request
     * @return mixed
     * 当前期数违约
     */
    public function currentAdvance();

    /**
     * @param Request $request
     * @return mixed
     * 一次结清、强制结清
     */
    public function forceSettle();

    /**
     * @param Request $request
     * @return mixed
     * 结清再贷
     */
    public function settleAgain();

    /**
     * @param Request $request
     * @return mixed
     * 续贷
     */
    public function continue();
}