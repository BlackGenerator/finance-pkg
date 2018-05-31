<?php
/**
 * 可续贷模型接口
 * User: test
 * Date: 17-12-5
 * Time: 下午5:40
 */

namespace Finance\FinanceInterfaceModel\Plan;

use Finance\FinanceInterfaceModel\Plan;

interface AgainPlan extends Plan
{
    /**
     * 获取可续贷标志
     * @return mixed
     */
    public function getAgainFlags();


    /**
     * 获取非续贷标志
     * @return mixed
     */
    public function getNotAgainFlags();


//    /**
//     * 获取可续贷方案
//     * @return mixed
//     */
//    public function getAgainPlan();
//
//    /**
//     * 获取非续贷方案
//     * @return mixed
//     */
//    public function getNotAgainPlan();
//
//    /**
//     * 续贷方案
//     * @return mixed
//     */
//    public function AgainPlan();
//
//    /**
//     * 取消续贷方案
//     * @return mixed
//     */
//    public function NotAgainPlan();

}