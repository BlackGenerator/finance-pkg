<?php
declare(strict_types=1);
namespace MiaoChe168\Finance\CustomerRepayment;

use MiaoChe168\Finance\Util\CustomerRepaymentAbstract\BeforeInterestAbstract;
use MiaoChe168\Finance\Util\CustomerRepaymentAbstract\EqualLimitAbstract;
use MiaoChe168\Finance\Util\CustomerRepaymentAbstract\EqualPrincipalAbstract;
use MiaoChe168\Finance\Util\Date;
use MiaoChe168\Finance\Util\ResultTrait;

/**
 * 逾期还款
 * Class OverdueRepayment
 * @package MiaoChe168\Finance\CustomerRepayment
 */
class OverdueRepayment
{
    use ResultTrait;
    private $beforeInterest;
    private $equalPrincipal;
    private $equalLimit;
    private $overdueDays;
    private $overdueExpense;

    /**
     * OverdueRepayment constructor.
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
            'current_repayment_time' =>
                $this->$plan->currentRepaymentDate($currentNper, $date)
                + Date::dateAddDays($date, $this->overdueDays),
            'next_repayment_time' =>
                $this->$plan->nextRepaymentDate($nper, $currentNper, $date)
                + Date::dateAddDays($date, $this->overdueDays),
        ] : false;
    }

    /**
     * 逾期天数
     * @param int $days
     * @return int
     */
    public function setOverdueDays(int $days):int
    {
        return $this->overdueDays = $days;
    }

    /**
     *逾期费用
     */
    public function setOverdueExpense()
    {
        // TODO::向关联的逾期费用表插入记录；
    }
}
