<?php
/**
 * 还款方案类
 */

namespace Finance\FinanceAbstract;

/**
 * Class RepaymentPlan
 * @package Finance\FinanceAbstract
 */
abstract class RepaymentPlan
{
    /**
     * 获取所有已激活方案
     * @param object $model
     * @param array $param
     * @return
     */
    public function getActivatePlan(object $model, array $param)
    {

    }

    /**
     * 获取所有未激活方案
     * @param object $model
     * @param array $param
     * @return
     */
    public function getNotActivatedPlan(object $model, array $param)
    {

    }

    /**
     * 获取已激活非续贷方案
     * @param object $model
     * @param array $param
     * @return
     */
    public function getActivateNotAgainPlan(object $model, array $param)
    {

    }

    /**
     * 获取所有未激活非续贷方案
     * @param object $model
     * @param array $param
     * @return
     */
    public function getNotActivateNotAgainPlan(object $model, array $param)
    {

    }

    /**
     * 获取已激活续贷方案
     * @param object $model
     * @param array $param
     * @return
     */
    public function getActivateAgainPlan(object $model, array $param)
    {

    }

    /**
     * 获取未激活续贷方案
     * @param object $model
     * @param array $param
     * @return
     */
    public function getNotActivateAgainPlan(object $model, array $param)
    {

    }

    /**
     * 更新方案
     * @param object $model
     * @param array $param
     * @param $key
     * @return
     */
    public function updatePlan(object $model, array $param, $key)
    {

    }

    /**
     * 检查方案
     * @param object $model
     * @param array $param
     * @param $key
     * @return
     */
    public function checkPlan(object $model, array $param, $key)
    {

    }

    /**
     * 删除方案
     * @param object $model
     * @param array $param
     * @param $key
     * @return
     */
    public function destroyPlan(object $model, array $param, $key)
    {

    }

    /**
     * 索引方案
     * @param object $model
     * @param array $param
     * @param $key
     * @return
     */
    public function indexPlan(object $model, array $param, $key)
    {

    }
}
