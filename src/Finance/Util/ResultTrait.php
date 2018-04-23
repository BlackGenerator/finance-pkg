<?php
declare(strict_types=1);
namespace MiaoChe168\Finance\Util;

use MiaoChe168\Finance\Exceptions\InvalidParameterException;

trait ResultTrait
{
    use CheckUtilTrait;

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
     */
    public function getResult(
        string $plan,
        int $money,
        float $interestRate,
        int $nper,
        int $currentNper,
        string $date,
        array $principal = null
    ):array {
        if ($plan == 'equalLimit') {
            $this->$plan->init($principal);
        }
        $this->checkNper($nper, $currentNper) && $this->checkDate($date);
            return [
                'shouldInterest' => $this->shouldInterest($money, $interestRate, $nper, $currentNper),
                'shouldMoney' => $this->shouldMoney($money, $nper, $currentNper),
                'surplusInterest' => $this->surplusInterest($money, $interestRate, $nper, $currentNper),
                'surplusPrincipal' => $this->surplusPrincipal($money, $nper, $currentNper),
                'rental' => $this->rental($money, $interestRate, $nper, $currentNper),
                'currentRepaymentDate' => $this->currentRepaymentDate($currentNper, $date),
                'nextRepaymentDate' => $this->nextRepaymentDate($nper, $currentNper, $date),
            ];
    }
}
