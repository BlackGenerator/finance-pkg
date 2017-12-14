<?php
/**
 * Created by PhpStorm.
 * User: test
 * Date: 17-12-5
 * Time: 下午5:35
 */

namespace Finance\FinanceInterfaceModel\Plan;

use Finance\FinanceInterfaceModel\Plan;

interface ServerPlan extends Plan
{
    /**
     * @return mixed
     */
    public function showActivated();

    public function index();

}
