<?php
/**
 * Created by PhpStorm.
 * User: phper
 * Date: 2017/12/20
 * Time: 12:05
 */
namespace Finance\FinanceAbstract;

use Finance\FinanceInterface\RepaymentExecptionHandle as RepaymentExecptionHandleInterface;
class RepaymentExecptionHandle implements RepaymentExecptionHandleInterface
{

    /**
     * 给距离下次还款时间还有15天的客户发送短信通知下次还款时间
     * @param array $param
     * @return
     */
    public function seedSMSRemindDiff15(array $param)
    {
        // TODO: Implement seedSMSRemindDiff15() method.
    }

    /**
     * 给当前已逾期客户发送短信通知
     * @param array $param
     * @return
     */
    public function seedSMSRemindOverdue(array $param)
    {
        // TODO: Implement seedSMSRemindOverdue() method.
    }
}