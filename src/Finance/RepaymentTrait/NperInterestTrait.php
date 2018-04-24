<?php
declare(strict_types=1);
namespace MiaoChe168\Finance\RepaymentTrait;

trait NperInterestTrait
{
    /**
     * 利息
     * @param int $money
     * @param float $interestRate
     * @return float
     */
    private function nperInterest(int $money, float $interestRate):float
    {
        return round($money * $interestRate / 100, 2);
    }
}
