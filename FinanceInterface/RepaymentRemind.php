<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/11/23
 * Time: 10:34
 * 还款提醒类
 */
namespace app\Finance\FinanceInterface;

interface RepaymentRemind
{
    /**
     * id索引查询
     * @param object $Model
     * @param array $param
     * @param int $id
     * @return
     */
    public function getRepaymentInfoById(object $Model,array $param, int $id);
    /**
     * 获取所有当前需要首次收费客户
     */
    public function getFirstCharge(object $Model,array $param);
    /**
     * 获取所有下期还款时间距离今日小于等于7天的的客户
     */
    public function getCurrentDiff7(object $Model,array $param);
    /**
     * 获取所有下期还款时间距离今日小于等于7天但未逾期的客户
     */
    public function getCurrentDiff7NotOverdue(object $Model,array $param);
    /**
     * 获取当前所有已逾期客户
     */
    public function getCurrentOverdue(object $Model,array $param);
    /**
     * 给距离下次还款时间还有15天的客户发送短信通知下次还款时间
     */
    public function seedSMSRemindDiff15(array $param);
    /**
     * 给当前已逾期客户发送短信通知
     */
    public function seedSMSRemindOverdue(array $param);


}