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
     * @param array $input
     * @return mixed
     */
    public function getActivatePlan(array $input);

    /**
     * @param array $input
     * @return mixed
     */
    public function getNotActivatedPlan(array $input);

    /**
     * @param array $input
     * @return mixed
     */
    public function getActivateNotAgainPlan(array $input);

    /**
     * @param array $input
     * @return mixed
     */
    public function getNotActivateNotAgainPlan(array $input);

    /**
     * @param array $input
     * @return mixed
     */
    public function getActivateAgainPlan(array $input);

    /**
     * @param array $input
     * @return mixed
     */
    public function getNotActivateAgainPlan(array $input);

    /**
     * @param array $input
     * @return mixed
     */
    public function indexPlan(array $input);
}