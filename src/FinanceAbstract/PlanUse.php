<?php
/**
 * 回款方案实现类
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/11/21
 * Time: 17:21
 */

namespace Finance\FinanceAbstract;

//use Finance\FinanceInterface\RepaymentPlan;
use Illuminate\Http\Request;
/**
 * Class PlanUse
 * @package app\Finance
 */
abstract class PlanUse
{
    // 最大可还款期数
    public $maxPeriods = 36;
    // 最小可还款款期数
    public $minPeriods= 3;
    // 利率（单位：%/月）
    public $interestRate= 1.79;
    // 逾期率（单位：%/天）
    public $overdueRate= 0.8;
    // plan 模型
    public $planModel;
    /**
     * 获取所有已激活方案
     * @param Request $request
     * @return mixed
     */
    public function getActivatePlan(Request $request)
    {
        $plan = $this->planModel->where('plan_status', '1')->get();
        return $plan;
    }

    /**
     * 获取所有未激活方案
     * @param Request $request
     * @return mixed
     */
    public function getNotActivatedPlan(Request $request)
    {
        $plan = $this->planModel->where('plan_status', '0')->get();
        return $plan;
    }
    /**
     * 获取已激活非续贷方案
     * @param Request $request
     * @return mixed
     */
    public function getActivateNotAgainPlan(Request $request)
    {
        $plan = $this->planModel->where('is_again', '0')->where('plan_status', '1')->get();
        return $plan;
    }

    /**
     * 获取所有未激活非续贷方案
     * @param Request $request
     * @return mixed
     */
    public function getNotActivateNotAgainPlan(Request $request)
    {
        $plan = $this->planModel->where('is_again', '0')->where('plan_status', '0')->get();
        return $plan;
    }

    /**
     * 获取已激活续贷方案
     * @param Request $request
     * @return mixed
     */
    public function getActivateAgainPlan(Request $request)
    {
        $plan = $this->planModel->where('is_again', '1')->where('plan_status', '1')->get();
        return $plan;
    }

    /**
     * 获取未激活续贷方案
     * @param Request $request
     * @return mixed
     */
    public function getNotActivateAgainPlan(Request $request)
    {
        $plan = $this->planModel->where('is_again', '1')->where('plan_status', '0')->get();
        return $plan;
    }

    /**
     * 更新方案
     * @param Request $request
     * @return bool
     */
    public function updatePlan(Request $request) : bool
    {
        $data = $request->all();
        unset($data['id']);
        if ($this->planModel->where('id', $request->id)->save($data)) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * 检查方案
     * @param Request $request
     * @return bool
     */
    public function checkPlan(Request $request) : bool
    {
        $data = $request->all();
        foreach ($data as $par) {
            if ($par['plan_periods'] > $this->maxPeriods) {
                return false;
            }
            if ($par['plan_periods'] < $this->minPeriods) {
                return false;
            }
            if ($par['plan_interest'] > $this->interestRate) {
                return false;
            }
            if ($par['overdue_rate'] > $this->overdueRate) {
                return false;
            }
            //如果存在相同的一条，就返回错误
            if ($this->planModel->where('periods', $par['periods'])->where('type', $par['type'])
                ->where('interest', $par['interest'])
                ->get()
            ) {
                return false;
            }
        }
        return true;
    }

    /**
     * 删除方案
     * @param Request $request
     * @return bool
     */
    public function destroyPlan(Request $request) : bool
    {
        $data = $request->all();
        if ($this->planModel->where('id', $data['id'])->delete()) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * 索引方案
     * @param Request $request
     * @return bool
     */
    public function indexPlan(Request $request)
    {
        $data = $request->all();
        if ($result = $this->planModel->where('id', $data['id'])->get()) {
            return $result;
        } else {
            return false;
        }
    }
}
