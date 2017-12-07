<?php
/**
 * 服务方抽象模型
 * User: su
 * Date: 17-12-5
 * Time: 下午11:33
 */

namespace Finance\FinanceAbstractModel;

use Finance\FinanceInterfaceModel\ActivatePlan;
use Finance\FinanceInterfaceModel\AgainPlan;
use Finance\FinanceTraitModel\ActivatePlan as ActivateTrait;
use Finance\FinanceTraitModel\AgainPlan as AgainTrait;
use Finance\FinanceTraitModel\Plan;

class ServerPlan implements AgainPlan, ActivatePlan
{
    use Plan;
    use ActivateTrait;
    use AgainTrait;

    public $maxPeriods = 36; // 最大可还款期数

    public $minPeriods= 3; // 最小可还款款期数

    public $interestRate= 1.79; // 利率（单位：%/月）

    public $overdueRate= 0.8; // 逾期率（单位：%/天）

    /**
     * 获取已激活非续贷方案
     * @return mixed
     */
    public function getActivateNotAgainFlags()
    {
        $this->planFlags = array_merge($this->planFlags, $this->getActivateFlags(), $this->getNotAgainFlags());
        return $this;
    }

    /**
     * 获取所有未激活非续贷方案
     * @return mixed
     */
    public function getNotActivateNotAgainFlags()
    {
        $this->planFlags = array_merge($this->planFlags, $this->getNotActivateFlags(), $this->getNotAgainFlags());
        return $this;
    }

    /**
     * 获取已激活续贷方案
     * @return mixed
     */
    public function getActivateAgainFlags()
    {
        $this->planFlags = array_merge($this->planFlags, $this->getActivateFlags(), $this->getAgainFlags());
        return $this;
    }

    /**
     * 获取未激活续贷方案
     * @return mixed
     */
    public function getNotActivateAgainFlags()
    {
        $this->planFlags = array_merge($this->planFlags, $this->getNotActivateFlags(), $this->getAgainFlags());
        return $this;
    }
}
