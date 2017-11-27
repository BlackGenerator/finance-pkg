<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/11/23
 * Time: 10:34
 * 还款提醒接口
 */
namespace Finance\FinanceInterface;

/**
 * Interface Remind
 * @package Finance\FinanceInterface
 */
interface Remind
{
    /**
     * id索引查询
     * @param int $key
     * @return
     */
    public function getRepaymentInfoById(int $key);

    /**
     * 获取所有当前需要首次收费客户
     * @param array $param
     * @return
     */
    public function getFirstCharge(array $param);

    /**
     * 获取所有下期还款时间距离今日小于等于7天的的客户
     * @param array $param
     * @return
     */
    public function getCurrentDiff7(array $param);

    /**
     * 获取所有下期还款时间距离今日小于等于7天但未逾期的客户
     * @param array $param
     * @return
     */
    public function getCurrentDiff7NotOverdue(array $param);

    /**
     * 获取当前所有已逾期客户
     * @param array $param
     * @return
     */
    public function getCurrentOverdue(array $param);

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
