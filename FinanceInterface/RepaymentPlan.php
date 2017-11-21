<?php
/**
 * 还款方案类
 */
namespace app\Finance\FinanceInterface;
abstract class RepaymentPlan
{
    // 最大可还款期数
    private $MaxPeriod;
    // 最小可还款款期数
    private $MinPeriod;
    // 利率（单位：%/月）
    private $InterestRate;
    // 逾期率（单位：%/天）
    private $OverdueRate;

    /**
     * 设置方案
     *
    */
    private function storePlan()
    {

    }

    /**
     * 获取方案
     *
    */
    private function gatPlan()
    {

    }

    /**
     * 更新方案
     *
    */
    private function updatePlan()
    {

    }

    /**
     * 检查方案
     *
    */
    private function checkPlan()
    {

    }

    /**
     * 删除方案
     *
    */
    private function destroyPlan()
    {

    }

    /**
     * 索引方案
     *
    */
    private function indexPlan()
    {

    }

}