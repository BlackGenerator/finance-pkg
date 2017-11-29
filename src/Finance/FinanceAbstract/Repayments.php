<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/11/28
 * Time: 17:35
 */
namespace Finance\FinanceAbstract;

use Finance\FinanceInterface\Repayment;
use Illuminate\Http\Request;

class Repayments implements Repayment
{

    /**
     * @param Request $request
     * @return mixed
     * 对比当期应还金额分析表单数据
     * 不符合返回，再次提交继续检查
     * 确定之后交给方法处理还款
     */
    public function checkRepayment(Request $request)
    {
        // TODO: Implement checkRepayment() method.
    }

    /**
     * @param Request $request
     * @return mixed
     * 判断是否结清
     * 可以id或者直接调用返回信息
     */
    public function checkSettle(Request $request)
    {
        // TODO: Implement checkSettle() method.
    }

    /**
     * @param Request $request
     * @return mixed
     * 获取操作人信息
     */
    public function getExecPeopleInfo(Request $request)
    {
        // TODO: Implement getExecPeopleInfo() method.
    }

    /**
     * @param Request $request
     * @return mixed
     * 正常还款
     */
    public function normal(Request $request)
    {
        // TODO: Implement normal() method.
    }

    /**
     * @param Request $request
     * @return mixed
     * 逾期还款
     */
    public function overdue(Request $request)
    {
        // TODO: Implement overdue() method.
    }

    /**
     * @param Request $request
     * @return mixed
     * 当前期数违约
     */
    public function currentAdvance(Request $request)
    {
        // TODO: Implement currentAdvance() method.
    }

    /**
     * @param Request $request
     * @return mixed
     * 一次结清、强制结清
     */
    public function forceSettle(Request $request)
    {
        // TODO: Implement forceSettle() method.
    }

    /**
     * @param Request $request
     * @return mixed
     * 结清再贷
     */
    public function settleAgain(Request $request)
    {
        // TODO: Implement settleAgain() method.
    }

    /**
     * @param Request $request
     * @return mixed
     * 续贷
     */
    public function continue(Request $request)
    {
        // TODO: Implement continue() method.
    }
}