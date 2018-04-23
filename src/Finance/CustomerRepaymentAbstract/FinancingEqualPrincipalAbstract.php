<?php
declare(strict_types=1);
namespace MiaoChe168\Finance\CustomerRepaymentAbstract;

use MiaoChe168\Finance\Util\Date;
use MiaoChe168\Finance\Util\CheckUtilTrait;
use MiaoChe168\Finance\Util\RepaymentInterface;
use MiaoChe168\Finance\Util\NperInterestTrait;

abstract class FinancingEqualPrincipalAbstract implements RepaymentInterface
{
    use CheckUtilTrait;
    use NperInterestTrait;

    /**
     * 获取计算结果
     * @param int $money
     * @param float $interestRate
     * @param int $nper
     * @param int $currentNper
     * @param string $date
     * @return array
     * @throws \MiaoChe168\Finance\Exceptions\InvalidParameterException
     */
    public function getResult(int $money, float $interestRate, int $nper, int $currentNper, string $date)
    {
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

    /**
     * 第一期应还本金
     * @param int $money
     * @param int $nper
     * @return float|int
     */
    private function fristNperPrincipal(int $money, int $nper)
    {
        return $money-intval($money/$nper)*($nper-1);
    }

    /**
     * 非第一期应还本金
     * @param int $money
     * @param int $nper
     * @return int
     */
    private function loanNperPrincipal(int $money, int $nper):int
    {
        return intval($money-$money/$nper*($nper-1));
    }

    /**
     * 应还利息
     * @param int $money
     * @param float $interest
     * @param int $nper
     * @param int $currentNper
     * @return float|int
     */
    public function shouldInterest(int $money, float $interest, int $nper, int $currentNper)
    {
        $shouldMoney =$money - ($money - intval($money/$nper)*($nper-1)) -  ($currentNper - 1) * intval($money-$money/$nper*($nper-1));
        return $currentNper === $nper ? 0 : $this->nperInterest($shouldMoney, $interest);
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
        //第零期利息
        $totalInterest = $money;
        //总利息
        for ($i=1; $i<$nper; $i++) {
            $totalInterest += ($money - ($money - intval($money/$nper)*($nper-1) -
                    ($nper - $i) * intval($money-$money/$nper*($nper-1))));
        }

        $surplusInterest = $totalInterest - $money;
        for ($j=2; $j<=$currentNper; $j++) {
            $surplusInterest -= ($money - ($money - intval($money/$nper)*($nper-1) -
                    ($currentNper - $j) * intval($money-$money/$nper*($nper-1))));
        }

        return $this->nperInterest($surplusInterest, $interestRate);
    }

    /**
     * 剩余本金
     * @param int $money
     * @param int $nper
     * @param int $currentNper
     * @return bool|float|int
     */
    public function surplusPrincipal(int $money, int $nper, int $currentNper)
    {
        if ($currentNper !== 1) {
            return $currentNper === 0 ? $money : $money
                - ($this->fristNperPrincipal($money, $nper))
                - ($this->loanNperPrincipal($money, $nper) * ($currentNper - 2));
        } else {
            return $money;
//            return $money - $this->fristNperPrincipal($money, $nper);
        }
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

    /**
     * 当前还款日期
     * @param int $currentNper
     * @param string $date
     * @return bool|string
     */
    public function currentRepaymentDate(int $currentNper, string $date)
    {
        return Date::dateAddMonth($date, $currentNper);
    }

    /**
     * 下期还款日期
     * @param int $nper
     * @param int $currentNper
     * @param string $date
     * @return bool|string
     */
    public function nextRepaymentDate(int $nper, int $currentNper, string $date)
    {
        return $currentNper === $nper ? '' : Date::dateAddMonth($date, $currentNper + 1);
    }
}
