<?php
declare(strict_types=1);
namespace MiaoChe168\Finance\CustomerRepayment;

use MiaoChe168\Finance\CustomerRepaymentAbstract\BeforeInterestAbstract;
use MiaoChe168\Finance\CustomerRepaymentAbstract\EqualLimitAbstract;
use MiaoChe168\Finance\CustomerRepaymentAbstract\EqualPrincipalAbstract;
use MiaoChe168\Finance\Util\Date;
use MiaoChe168\Finance\Util\ResultTrait;

/**
 * 违约还款
 * Class BreachOfContractPayment
 * @package MiaoChe168\Finance\CustomerRepayment
 */
class BreachOfContractPayment
{
    use ResultTrait;
    private $beforeInterest;
    private $equalPrincipal;
    private $equalLimit;
    private $breachOfContractDays;

    /**
     * BreachOfContractRepayment constructor.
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
     * @param float $interestRate
     * @param int $nper
     * @param int $currentNper
     * @param string $date
     * @return array|bool
     * @throws \MiaoChe168\Finance\Exceptions\InvalidParameterException
     */
    public function getResult(string $plan, int $money, float $interestRate, int $nper, int $currentNper, string $date)
    {
        return $this->checkPlan($plan) && $this->checkNper($nper, $currentNper) && $this->checkDate($date) ? [
            'shouldInterest' => $this->$plan->shouldInterest($money, $interestRate, $nper, $currentNper),
            'shouldMoney' => $this->$plan->shouldMoney($money, $nper, $currentNper),
            'surplusInterest' => $this->$plan->surplusInterest($money, $interestRate, $nper, $currentNper),
            'surplusPrincipal' => $this->$plan->surplusPrincipal($money, $nper, $currentNper),
            'rental' => $this->$plan->rental($money, $interestRate, $nper, $currentNper),
            'currentRepaymentDate' =>
                $this->$plan->currentRepaymentDate($currentNper, $date)
                + Date::dateAddDays($date, $this->breachOfContractDays),
            'nextRepaymentDate' =>
                $this->$plan->nextRepaymentDate($nper, $currentNper, $date)
                + Date::dateAddDays($date, $this->breachOfContractDays),
        ] : false;
    }

    /**
     * 违约天数
     * @param int $days
     * @return int
     */
    public function setBreachOfContractDays(int $days):int
    {
        return $this->breachOfContractDays = $days;
    }

    /**
     *违约费用
     */
    public function setBreachOfContractExpense()
    {
        // TODO::向关联的违约费用表插入记录；
    }
}
