<?php
/**
 * 还款提醒类
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/11/23
 * Time: 14:55
 * 还款提醒类
 */
namespace Finance\FinanceAbstract;

use Finance\FinanceInterface\Remind;
use Finance\FinanceAbstract\RepaymentDetail;

/**
 * Class RepaymentRemind
 * @package Finance\FinanceAbstract
 */
abstract class RepaymentRemind implements Remind
{
    /**
     * id索引查询
     * @param \Finance\FinanceAbstract\RepaymentDetail $repaymentDetail
     * @param int $key
     * @return mixed
     */
    public function getRepaymentInfoById(RepaymentDetail $repaymentDetail, int $key)
    {
        $result = $repaymentDetail->show($key);
        return $result;
    }
    /**
     * 获取所有当前需要首次收费客户
     * @param object $model
     * @param array $param
     */
    public function getFirstCharge(object $model, array $param)
    {
        $transform = $model->where('charge_sts', 1)->get();
        return $transform;
    }

    /**
     * 获取所有下期还款时间距离今日小于等于7天的的客户
     * @param object $Model
     * @param array $param
     * @return
     */
    public function getCurrentDiff7(object $Model, array $param)
    {
        $transform = $Model->where('charge_sts', 1)->get();
        return $transform;
    }

    /**
     * 获取所有下期还款时间距离今日小于等于7天但未逾期的客户
     * @param object $Model
     * @param array $param
     * @return
     */
    public function getCurrentDiff7NotOverdue(object $Model, array $param)
    {
        $transform = $Model->where('charge_sts', 1)->get();
        return $transform;
    }

    /**
     * 获取当前所有已逾期客户
     * @param object $Model
     * @param array $param
     * @return
     */
    public function getCurrentOverdue(object $Model, array $param)
    {
        $transform = $Model->where('charge_sts', 1)->get();
        return $transform;
    }

    /**
     * 给距离下次还款时间还有15天的客户发送短信通知下次还款时间
     * @param array $param
     * @return mixed
     */
    public function seedSMSRemindDiff15(array $param)
    {
        $transform = $Model->where('charge_sts', 1)->get();
        return $transform;
    }

    /**
     * 给当前已逾期客户发送短信通知
     * @param array $param
     * @return mixed
     */
    public function seedSMSRemindOverdue(array $param)
    {
        $transform = $model->where('charge_sts', 1)->get();
        return $transform;
    }



}