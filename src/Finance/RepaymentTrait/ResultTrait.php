<?php
declare(strict_types=1);
namespace MiaoChe168\Finance\RepaymentTrait;

use MiaoChe168\Finance\Exceptions\InvalidParameterException;
use MiaoChe168\Finance\Exceptions\InvalidPrincipalException;
use MiaoChe168\Finance\Exceptions\InvalidDateException;

trait ResultTrait
{
    use CheckParameterTrait;
    use CheckPrincipalTrait;

    /**
     * 获取计算结果
     * @param string $plan
     * @param int $money
     * @param float $interestRate
     * @param int $nper
     * @param int $currentNper
     * @param string $date
     * @param array|null $principal
     * @return array
     * @throws InvalidParameterException
     * @throws InvalidPrincipalException
     * @throws InvalidDateException
     */
    public function getResult(
        string $plan,
        int $money,
        float $interestRate,
        int $nper,
        int $currentNper,
        string $date,
        ?array $principal = null
    ):array {
        $this->checkPlan($plan);
        if ($plan === 'equalLimit'
            && $this->checkNperPrincipal($principal, $nper)
            && $this->checkPrincipalMoney($principal, $money)) {
            $this->$plan->init($principal);
        }
        $this->checkNper($nper, $currentNper) && $this->checkDate($date);
            return [
                'shouldInterest' => $this->$plan->shouldInterest($money, $interestRate, $nper, $currentNper),
                'shouldMoney' => $this->$plan->shouldMoney($money, $nper, $currentNper),
                'surplusInterest' => $this->$plan->surplusInterest($money, $interestRate, $nper, $currentNper),
                'surplusPrincipal' => $this->$plan->surplusPrincipal($money, $nper, $currentNper),
                'rental' => $this->$plan->rental($money, $interestRate, $nper, $currentNper),
                'currentRepaymentDate' => $this->$plan->currentRepaymentDate($currentNper, $date),
                'nextRepaymentDate' => $this->$plan->nextRepaymentDate($nper, $currentNper, $date),
            ];
    }
}
