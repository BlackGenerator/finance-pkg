<?php
/**
 * 客户还款类
 * User: Administrator
 * Date: 2017/11/28
 * Time: 17:35
 */
namespace Finance\FinanceAbstract;

use Finance\FinanceInterface\Repayment;
use Illuminate\Http\Request;

class Repayments implements Repayment
{
    protected $CustomerList;
    protected $CustomerRepayment;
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
        $input = $request->all();
        //如果是再次提交
        if ($input['force_sta'] === "true") {
            return '';
        }
        //不是再次提交

        return null;
    }
    /**
     * @param array $submit
     * @return mixed
     * 检查输入字符
     */
    public function checkSubmitString(array $submit)
    {
        return null;
    }
    /**
     * @param array $submit
     * @return mixed
     * 查表对比当期应还金额
     */
    protected function equalShould(array $submit)
    {
        return null;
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
    /**
     * @param object $model
     * @return mixed
     * 设置客户流水表
     */
    public function setCustomerList(object $model) : void
    {
        $this->CustomerList = $model;
    }
    /**
     * @param object $model
     * @return mixed
     * 获取客户流水表
     */
    public function getCustomerList()
    {
        return $this->CustomerList;
    }
    /**
     * @param object $model
     * @return mixed
     * 设置客户流水表
     */
    public function setCustomerRepayment(object $model) : void
    {
        $this->CustomerRepayment = $model;
    }
    /**
     * @param object $model
     * @return mixed
     * 获取客户流水表
     */
    public function getCustomerRepayment()
    {
        return $this->CustomerRepayment;
    }
}