<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/11/23
 * Time: 10:34
 * 还款提醒接口
 */
namespace Finance\FinanceInterface;

use Finance\FinanceAbstract\RepaymentDetail;
use Finance\Util\Repayment;

/**
 * Interface Remind
 * @package Finance\FinanceInterface
 */
interface Remind
{
    /**
     * id索引查询
     * @param RepaymentDetail $repaymentDetail
     * @param int $key
     * @return
     */
    public function getRepaymentInfoById(RepaymentDetail $repaymentDetail, int $key);

    /**
     * 获取所有当前需要首次收费客户
     * @param object $model
     * @param array $param
     * @return
     */
    public function getFirstCharge(object $model, array $param);

    /**
     * 获取所有下期还款时间距离今日小于等于7天的的客户
     * @param object $model
     * @param array $param
     * @return
     */
    public function getCurrentDiff7(object $model, array $param);

    /**
     * 获取所有下期还款时间距离今日小于等于7天但未逾期的客户
     * @param object $model
     * @param array $param
     * @return
     */
    public function getCurrentDiff7NotOverdue(object $model, array $param);

    /**
     * 获取当前所有已逾期客户
     * @param object $model
     * @param array $param
     * @return
     */
    public function getCurrentOverdue(object $model, array $param);

    /**
     * 给距离下次还款时间还有15天的客户发送短信通知下次还款时间
     * @param array $param
     * @return
     */
    public function seedSMSRemindDiff15(array $param);

    /**
     * 给当前已逾期客户发送短信通知
     * @param array $param
     * @return
     */
    public function seedSMSRemindOverdue(array $param);
}
