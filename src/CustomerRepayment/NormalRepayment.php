<?php

namespace MiaoChe168\Finance\CustomerRepayment;

use MiaoChe168\Finance\Util\CheckUtilTrait;
use MiaoChe168\Finance\Util\CustomerRepaymentAbstract\BeforeInterestAbstract;
use MiaoChe168\Finance\Util\CustomerRepaymentAbstract\EqualLimitAbstract;
use MiaoChe168\Finance\Util\CustomerRepaymentAbstract\EqualPrincipalAbstract;

/**
 * 正常还款
 * Class NormalRepayment
 * @package MiaoChe168\Finance\CustomerRepayment
 */
class NormalRepayment
{
    use CheckUtilTrait;
    private $beforeInterest;
    private $equalPrincipal;
    private $equalLimit;

    /**
     * NormalRepayment constructor.
     */
    public function __construct()
    {
        $this->beforeInterest = new class extends BeforeInterestAbstract{
        };
        $this->equalPrincipal = new class extends EqualPrincipalAbstract{
        };
        $this->equalLimit = new class extends EqualLimitAbstract{
        };
    }

    /**
     * @param string $plan
     * @return bool
     */
    private function checkPlan(string $plan):bool
    {
        return $plan === 'beforeInterest' || $plan === 'equalPrincipal' || $plan === 'equalLimit' ? true : false;
    }

    /**
     * 获取计算结果
     * @param string $plan
     * @param int $money
     * @param float $interest
     * @param int $nper
     * @param int $currentNper
     * @param string $date
     * @return array|bool
     */
    public function getResult(string $plan, int $money, float $interest, int $nper, int $currentNper, string $date)
    {
        return $this->checkPlan($plan) && $this->checkNper($nper, $currentNper) && $this->checkDate($date) ? [
            'should_interest' => $this->$plan->shouldInterest($money, $interest, $nper, $currentNper),
            'should_money' => $this->$plan->shouldMoney($money, $nper, $currentNper),
            'actual_interest' => $this->$plan->actualInterest($money, $interest, $nper, $currentNper),
            'surplus_principal' => $this->$plan->surplusPrincipal($money, $nper, $currentNper),
            'rental' => $this->$plan->rental($money, $interest, $nper, $currentNper),
            'current_repayment_time' => $this->$plan->currentRepaymentDate($currentNper, $date),
            'next_repayment_time' => $this->$plan->nextRepaymentDate($nper, $currentNper, $date),
        ] : false;
    }
}
