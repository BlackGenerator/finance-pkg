<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/4
 * Time: 10:34
 */
namespace Finance\FinanceTraitModel;

trait ServerPlanGet
{
    /**
     * 获取所有已激活方案
     * @return mixed
     */
    public function getActivatePlan()
    {
        $plan = $this->planModel->where($this->activateFlags)->get();
        return $plan;
    }

    /**
     * 获取所有未激活方案
     * @return mixed
     */
    public function getNotActivatedPlan()
    {
        $plan = $this->planModel->where($this->notActivatedFlags);
        return $plan;
    }
    /**
     * 获取已激活非续贷方案
     * @return mixed
     */
    public function getActivateNotAgainPlan()
    {
        $plan = $this->planModel->where($this->notAgainFlags)->where($this->activateFlags);
        return $plan;
    }

    /**
     * 获取所有未激活非续贷方案
     * @return mixed
     */
    public function getNotActivateNotAgainPlan()
    {
        $plan = $this->planModel->where($this->notAgainFlags)->where($this->notActivatedFlags);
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
    /**
     * 索引方案
     * @return bool
     */
    public function indexPlan()
    {
        return !($result = $this->planModel->find($this->key)) ? false : $result;
    }
}
