<?php
/**
 * 还款方案类
 */

namespace Finance\FinanceAbstractModel;

/**
 * Class RepaymentPlan
 * @package Finance\FinanceAbstractModel
 */
abstract class RepaymentPlan extends Base
{
    /**
     * 获取所有已激活方案
     * @param Server $server
     * @param int $key
     * @return mixed
     */
    public function getActivatePlan(Server $server, int $key)
    {
        return $server->show($key);
    }

    /**
     * 获取所有未激活方案
     */
    public function getNotActivatedPlan()
    {

    }

    /**
     * 获取已激活非续贷方案
     */
    public function getActivateNotAgainPlan()
    {

    }

    /**
     * 获取所有未激活非续贷方案
     */
    public function getNotActivateNotAgainPlan()
    {

    }

    /**
     * 获取已激活续贷方案
     */
    public function getActivateAgainPlan()
    {

    }

    /**
     * 获取未激活续贷方案
     */
    public function getNotActivateAgainPlan()
    {

    }

    /**
     * 更新方案
     */
    public function updatePlan()
    {

    }

    /**
     * 检查方案
     */
    public function checkPlan()
    {

    }

    /**
     * 删除方案
     */
    public function destroyPlan()
    {

    }

    /**
     * 索引方案
     */
    public function indexPlan()
    {

    }
}
