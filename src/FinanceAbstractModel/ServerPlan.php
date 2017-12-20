<?php
/**
 * 服务方抽象模型
 * User: su
 * Date: 17-12-5
 * Time: 下午11:33
 */

namespace Finance\FinanceAbstractModel;

use Finance\FinanceInterfaceModel\Plan;
use Finance\FinanceInterfaceModel\Plan\ActivatePlan;
use Finance\FinanceInterfaceModel\Plan\AgainPlan;
use Finance\FinanceTraitModel\Plan\ActivatePlan as ActivateTrait;
use Finance\FinanceTraitModel\Plan\AgainPlan as AgainTrait;
use Finance\FinanceTraitModel\Plan as PlanTrait;

class ServerPlan implements Plan, AgainPlan, ActivatePlan
{
    use PlanTrait;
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
        $this->plan = array_merge($this->plan, $this->activateFlags, $this->notAgainFlags);
        return $this;
    }

    /**
     * 获取所有未激活非续贷方案
     * @return mixed
     */
    public function getNotActivateNotAgainFlags()
    {
        $this->plan = array_merge($this->plan, $this->notActivateFlags, $this->notAgainFlags);
        return $this;
    }

    /**
     * 获取已激活续贷方案
     * @return mixed
     */
    public function getActivateAgainFlags()
    {
        $this->plan = array_merge($this->plan, $this->activateFlags, $this->againFlags);
        return $this;
    }

    /**
     * 获取未激活续贷方案
     * @return mixed
     */
    public function getNotActivateAgainFlags()
    {
        $this->plan = array_merge($this->plan, $this->notActivateFlags, $this->againFlags);
        return $this;
    }
}
