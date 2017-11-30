<?php
/**
 * 提醒接口
 * User: Administrator
 * Date: 2017/11/23
 * Time: 10:34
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
    public function getInfoById(int $key);

    /**
     * 传入条件获取所需客户信息
     * @param array $condition
     * @return mixed
     */
    public function getClientInfo(array $condition);

    /**
     * 设置提醒内容
     * @return mixed
     */
    public function setRemind();

    /**
     * 推送提醒
     * @return mixed
     */
    public function pushRemind();

//    /**
//     * 获取所有当前需要首次收费客户
//     * @param array $param
//     * @return
//     */
//    public function getFirstCharge(array $param);
//
//    /**
//     * 获取所有下期还款时间距离今日小于等于7天的的客户
//     * @param array $param
//     * @return
//     */
//    public function getCurrentDiff7(array $param);
//
//    /**
//     * 获取所有下期还款时间距离今日小于等于7天但未逾期的客户
//     * @param array $param
//     * @return
//     */
//    public function getCurrentDiff7NotOverdue(array $param);
//
//    /**
//     * 获取当前所有已逾期客户
//     * @param array $param
//     * @return
//     */
//    public function getCurrentOverdue(array $param);
//
//    /**
//     * 给距离下次还款时间还有15天的客户发送短信通知下次还款时间
//     * @param array $param
//     * @return
//     */
//    public function seedSMSRemindDiff15(array $param);
//
//    /**
//     * 给当前已逾期客户发送短信通知
//     * @param array $param
//     * @return
//     */
//    public function seedSMSRemindOverdue(array $param);
}
