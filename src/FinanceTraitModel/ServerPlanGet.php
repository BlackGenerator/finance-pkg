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
     * @param array $input
     * @return mixed
     */
    public function getActivatePlan(array $input)
    {
        $plan = $this->planModel->where('plan_status', '1')->get();
        return $plan;
    }

    /**
     * 获取所有未激活方案
     * @param array $input
     * @return mixed
     */
    public function getNotActivatedPlan(array $input)
    {
        $plan = $this->planModel->where('plan_status', '0')->get();
        return $plan;
    }
    /**
     * 获取已激活非续贷方案
     * @param array $input
     * @return mixed
     */
    public function getActivateNotAgainPlan(array $input)
    {
        $plan = $this->planModel->where('is_again', '0')->where('plan_status', '1')->get();
        return $plan;
    }

    /**
     * 获取所有未激活非续贷方案
     * @param array $input
     * @return mixed
     */
    public function getNotActivateNotAgainPlan(array $input)
    {
        $plan = $this->planModel->where('is_again', '0')->where('plan_status', '0')->get();
        return $plan;
    }

    /**
     * 获取已激活续贷方案
     * @param array $input
     * @return mixed
     */
    public function getActivateAgainPlan(array $input)
    {
        $plan = $this->planModel->where('is_again', '1')->where('plan_status', '1')->get();
        return $plan;
    }

    /**
     * 获取未激活续贷方案
     * @param array $input
     * @return mixed
     */
    public function getNotActivateAgainPlan(array $input)
    {
        $plan = $this->planModel->where('is_again', '1')->where('plan_status', '0')->get();
        return $plan;
    }
    /**
     * 索引方案
     * @param array $input
     * @return bool
     */
    public function indexPlan(array $input)
    {
        if ($result = $this->planModel->where('id', $input['id'])->get()) {
            return $result;
        } else {
            return false;
        }
    }
}