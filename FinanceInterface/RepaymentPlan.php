<?php
/**
 * 还款方案类
 */
namespace app\Finance\FinanceInterface;


interface RepaymentPlan
{
    /**
     * 获取所有已激活方案
     *
    */
    public function getActivatePlan(object $Model,array $param);
    /**
     * 获取所有未激活方案
     *
     */
    public function getNotActivatedPlan(object $Model,array $param);
    /**
     * 获取已激活非续贷方案
     *
     */
    public function getActivateNotAgainPlan(object $model,array $param);

    /**
     * 获取所有未激活非续贷方案
     *
     */
    public function getNotActivateNotAgainPlan(object $Model,array $param);
    /**
     * 获取已激活续贷方案
     *
     */
    public function getActivateAgainPlan(object $model,array $param);
    /**
     * 获取未激活续贷方案
     *
     */
    public function getNotActivateAgainPlan(object $model,array $param);

    /**
     * 更新方案
     *
    */
    public function updatePlan(object $model,array $param,$id);

    /**
     * 检查方案
     *
    */
    public function checkPlan(object $model,array $param,$id);

    /**
     * 删除方案
     *
    */
    public function destroyPlan(object $model,array $param,$id);

    /**
     * 索引方案
     *
    */
    public function indexPlan(object $model,array $param,$id);

}