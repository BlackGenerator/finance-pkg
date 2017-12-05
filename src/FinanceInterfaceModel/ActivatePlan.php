<?php
/**
 * Created by PhpStorm.
 * User: test
 * Date: 17-12-5
 * Time: 下午5:38
 */

namespace FinanceInterfaceModel;

interface ActivatePlan extends Plan
{
    /**
     * @return mixed
     */
    public function getActivatePlan();

    /**
     * @return mixed
     */
    public function getNotActivatedPlan();
}
