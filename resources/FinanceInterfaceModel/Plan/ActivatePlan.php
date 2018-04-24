<?php
/**
 * 可激活方案模型接口
 * User: test
 * Date: 17-12-5
 * Time: 下午5:38
 */

namespace Finance\FinanceInterfaceModel\Plan;

use Finance\FinanceInterfaceModel\Plan;

interface ActivatePlan extends Plan
{
    /**
     * 获取已激活标志
     * @return mixed
     */
    public function getActivateFlags();

    /**
     * 获取未激活标志
     * @return mixed
     */
    public function getNotActivateFlags();


//    /**
//     * 获取已激活方案
//     * @return mixed
//     */
//    public function getActivatedPlan();
//
//    /**
//     * 获取未激活方案
//     * @return mixed
//     */
//    public function getNotActivatedPlan();
//
//    /**
//     * 激活方案
//     * @return mixed
//     */
//    public function ActivatePlan();
//
//    /**
//     * 取消激活方案
//     * @return mixed
//     */
//    public function NotActivatePlan();
}
