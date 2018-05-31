<?php
declare(strict_types=1);
namespace MiaoChe168\Finance\CustomerRepaymentAbstract;

use MiaoChe168\Finance\RepaymentTrait\CheckParameterTrait;
use MiaoChe168\Finance\RepaymentTrait\RepaymentDateTrait;
use MiaoChe168\Finance\RepaymentInterface\RepaymentInterface;
use MiaoChe168\Finance\RepaymentTrait\NperInterestTrait;

abstract class EqualPrincipalAbstract implements RepaymentInterface
{
    use CheckParameterTrait;
    use NperInterestTrait;
    use RepaymentDateTrait;

    /**
     * 第一期应还本金
     * @param int $money
     * @param int $nper
     * @return float|int
     */
    private function fristNperPrincipal(int $money, int $nper)
    {
        return $money - floor($money/$nper)*($nper-1);
    }

    /**
     * 非第一期应还本金
     * @param int $money
     * @param int $nper
     * @return float
     */
    private function loanNperPrincipal(int $money, int $nper):float
    {
        return floor($money-$money/$nper*($nper-1));
    }

    /**
     * 应还利息
     * @param int $money
     * @param float $interestRate
     * @param int $nper
     * @param int $currentNper
     * @return float|int
     */
    public function shouldInterest(int $money, float $interestRate, int $nper, int $currentNper)
    {
        return $currentNper === $nper ? 0 : $this->nperInterest($money, $interestRate);
    }

    /**
     * 应还本金
     * @param int $money
     * @param int $nper
     * @param int $currentNper
     * @return float|int
     */
    public function shouldMoney(int $money, int $nper, int $currentNper)
    {
        if ($currentNper !== 1) {
            return $currentNper <= 0 ? 0 : $this->loanNperPrincipal($money, $nper);
        } else {
            return $this->fristNperPrincipal($money, $nper);
        }
    }

    /**
     * 剩余利息
     * @param int $money
     * @param float $interestRate
     * @param int $nper
     * @param int $currentNper
     * @return float
     */
    public function surplusInterest(int $money, float $interestRate, int $nper, int $currentNper):float
    {
//        return ($nper - $currentNper ) *  $this->nperInterest($money, $interestRate);
        return ($nper *  $this->nperInterest($money, $interestRate));
    }

    /**
     * 剩余本金
     * @param int $money
     * @param int $nper
     * @param int $currentNper
     * @return float|int
     */
    public function surplusPrincipal(int $money, int $nper, int $currentNper)
    {
//        if ($currentNper !== 1) {
//            return $currentNper === 0 ? $money : $money
//                - ($this->fristNperPrincipal($money, $nper))
//                - ($this->loanNperPrincipal($money, $nper) * ($currentNper - 2));
//        } else {
//            return $money;
////            return $money - $this->fristNperPrincipal($money, $nper);
//        }
        return $money;
    }

    /**
     * 应还总额
     * @param int $money
     * @param float $interestRate
     * @param int $nper
     * @param int $currentNper
     * @return float|int
     */
    public function rental(int $money, float $interestRate, int $nper, int $currentNper)
    {
        if ($currentNper === 1) {
            return $this->fristNperPrincipal($money, $nper) + $this->nperInterest($money, $interestRate);
        } elseif ($currentNper === 0) {
            return $this->nperInterest($money, $interestRate);
        } elseif ($currentNper === $nper) {
            return $this->loanNperPrincipal($money, $nper);
        } else {
            return $this->loanNperPrincipal($money, $nper) + $this->nperInterest($money, $interestRate);
        }
    }
}
