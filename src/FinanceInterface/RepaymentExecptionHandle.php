<?php
/**
 * 还款异常处理
 * Created by PhpStorm.
 * User: phper
 * Date: 2017/12/20
 * Time: 12:01
 */
namespace Finance\FinanceInterface;

interface RepaymentExecptionHandle
{
    /**
     * 给距离下次还款时间还有15天的客户发送短信通知下次还款时间
     * @param array $param
     * @return
     */
    public function seedSMSRemindDiff15($firstDate,$lastDate);

    /**
     * 给当前已逾期客户发送短信通知
     * @param array $param
     * @return
     */
    public function seedSMSRemindOverdue(array $param);
}