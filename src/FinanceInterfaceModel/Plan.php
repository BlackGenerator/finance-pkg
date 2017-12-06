<?php
/**
 * 基础方案模型接口
 * User: test
 * Date: 17-12-5
 * Time: 下午5:30
 */

namespace Finance\FinanceInterfaceModel;

interface Plan
{
    /**
     * @return mixed
     */
    public function getPlanModel();

    /**
     * @return mixed
     */
    public function getPlanFlags();

}
