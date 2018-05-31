<?php
/**
 * 服务方基本信息模型接口
 * User: test
 * Date: 17-12-1
 * Time: 下午4:30
 */

namespace Finance\FinanceInterfaceModel;

interface ServerPlanSave
{

    /**
     * 设置更新方案
     * @param array $input
     * @return mixed
     */
    public function updatePlan(array $input) : bool;
}
