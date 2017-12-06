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

class ServerPlan implements AgainPlan, ActivatePlan
{
    use ActivateTrait;
    use AgainTrait;

    public $maxPeriods = 36; // 最大可还款期数

    public $minPeriods= 3; // 最小可还款款期数

    public $interestRate= 1.79; // 利率（单位：%/月）

    public $overdueRate= 0.8; // 逾期率（单位：%/天）

    public $model;  // plan 模型

    // 主键
    public $key = 'id';

    /**
     * 获取已激活非续贷方案
     * @return mixed
     */
    public function getActivateNotAgainPlan()
    {
        $plan = $this->model->where($this->getActivatedFlags())->where($this->activateFlags);
        return $plan;
    }

    /**
     * 获取所有未激活非续贷方案
     * @return mixed
     */
    public function getNotActivateNotAgainPlan()
    {
        $plan = $this->model->where($this->notAgainFlags)->where($this->notActivatedFlags);
        return $plan;
    }

    /**
     * 获取已激活续贷方案
     * @return mixed
     */
    public function getActivateAgainPlan()
    {
        $plan = $this->planModel->where($this->againFlags)->where($this->activateFlags);
        return $plan;
    }

    /**
     * 获取未激活续贷方案
     * @return mixed
     */
    public function getNotActivateAgainPlan()
    {
        $plan = $this->planModel->where($this->againFlags)->where($this->notActivatedFlags);
        return $plan;
    }


}