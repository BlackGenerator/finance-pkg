<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/11/21
 * Time: 17:21
 */
/*回款方案实现类*/
namespace app\Finance;

use app\Finance\FinanceInterface\RepaymentPlan;


class PlanUse implements RepaymentPlan
{
    // 最大可还款期数
    protected $Maxperiod = 36;
    // 最小可还款款期数
    protected $MINPERIOD= 3;
    // 利率（单位：%/月）
    protected $INTERESTRATE= 1.79;
    // 逾期率（单位：%/天）
    protected $OVERDUERATE= 0.8;

    /**
     * 获取所有已激活方案
     *
     */
    public function getActivatePlan(object $model,array $param){
        $plan = $model->where('plan_status','1')->select();
        return $plan;
    }
    /**
     * 获取所有未激活方案
     *
     */
    public function getNotActivatedPlan(object $model,array $param){
        $plan = $model->where('plan_status','0')->select();
        return $plan;
    }
    /**
     * 获取已激活非续贷方案
     *
     */
    public function getActivateNotAgainPlan(object $model,array $param){
        $plan = $model->where('is_again','0')->where('plan_status','1')->select();
        return $plan;
    }
    /**
     * 获取所有未激活非续贷方案
     *
     */
    public function getNotActivateNotAgainPlan(object $model,array $param){
        $plan = $model->where('is_again','0')->where('plan_status','0')->select();
        return $plan;
    }
    /**
     * 获取已激活续贷方案
     *
     */
    public function getActivateAgainPlan(object $model,array $param){
        $plan = $model->where('is_again','1')->where('plan_status','1')->select();
        return $plan;
    }
    /**
     * 获取未激活续贷方案
     *
     */
    public function getNotActivateAgainPlan(object $model,array $param){
        $plan = $model->where('is_again','1')->where('plan_status','0')->select();
        return $plan;
    }
    /**
     * 更新方案
     *
     */
    public function updatePlan(object $model,array $param,$id) : bool
    {
        if($model->where('id',$id)->save($param)){
            return true;
        }else{
            return false;
        }
    }
    /**
     * 检查方案
     *
     */
    public function checkPlan(object $model,array $param,$id) : bool
    {
        $check = true;
        foreach($param as $par){
            if($par['plan_periods'] > $this->Maxperiod){
                $check = false;
                break;
            }
            if($par['plan_periods'] < $this->MINPERIOD){
                $check = false;
                break;
            }
            if($par['plan_interest'] > $this->INTERESTRATE){
                $check = false;
                break;
            }
            if($par['overdue_rate'] > $this->OVERDUERATE){
                $check = false;
                break;
            }
            //如果存在相同的一条，就返回错误
            if($model->where('plan_periods',$par['plan_periods'])->where('plan_type',$par['plan_type'])
                ->where('plan_interest',$par['plan_interest'])->where('plan_periods',$par['plan_periods'])
            ){
                $check = false;
                break;
            }
        }
        return $check;
    }
    /**
     * 删除方案
     *
     */
    public function destroyPlan(object $model,array $param,$id) : bool
    {
        if($model->where('id',$id)->delete()){
            return true;
        }else{
            return false;
        }
    }
    /**
     * 索引方案
     *
     */
    public function indexPlan(object $model,array $param,$id)
    {
        if($result = $model->where('id',$id)->select()){
            return $result;
        }else{
            return false;
        }
    }

}