<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/4
 * Time: 10:33
 */
namespace Finance\FinanceInterfaceModel;

interface ServerPlanGet
{
    /**
     * @return mixed
     */
    public function getActivatePlan();

    /**
     * @return mixed
     */
    public function getNotActivatedPlan();

    /**
     * @return mixed
     */
    public function getActivateNotAgainPlan();

    /**
     * @return mixed
     */
    public function getNotActivateNotAgainPlan();

    /**
     * @return mixed
     */
    public function getActivateAgainPlan();

    /**
     * @return mixed
     */
    public function getNotActivateAgainPlan();

    /**
     * @return mixed
     */
    public function indexPlan();
}
