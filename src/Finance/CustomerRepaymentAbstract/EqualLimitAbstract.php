<?php

namespace MiaoChe168\Finance\CustomerRepaymentAbstract;

use MiaoChe168\Finance\Util\Date;
use MiaoChe168\Finance\Util\NperInterestTrait;
use MiaoChe168\Finance\Util\RepaymentInterface;

abstract class EqualLimitAbstract implements RepaymentInterface
{
    use NperInterestTrait;
    protected static $principal;

    public function init(array $principal):self
    {
        static::$principal = $principal;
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
        if ($currentNper == 1) {
            return $this->nperInterest($money - self::$principal[$currentNper - 1], $interestRate);
        } elseif ($currentNper == $nper) {
            return 0;
        } else {
            $count = count(self::$principal);
            for ($i=0; $i<$count; $i++) {
                $money -= self::$principal[$i];
                if ($i == $currentNper - 1) {
                    return $this->nperInterest($money, $interestRate);
                }
            }
        }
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
        if ($currentNper == 1) {
            return self::$principal[$currentNper - 1];
        } else {
            $count = count(self::$principal);
            for ($i=0; $i<=$count; $i++) {
                if ($i == $currentNper - 1) {
                    return self::$principal[$i];
                }
            }
        }
    }

    /**
     * 剩余利息
     * @param int $money
     * @param float $interestRate
     * @param int $nper
     * @param int $currentNper
     * @return string
     */
    public function surplusInterest(int $money, float $interestRate, int $nper, int $currentNper):string
    {
        $data = $money;
        $sum = $money;
        $count = count(self::$principal);
        for ($i=0; $i<$count-1; $i++) {
            $data -= self::$principal[$i];
            $sum += $data;
        }

        $array = $money;
        for ($j=0; $j<$currentNper-1; $j++) {
            $money -= self::$principal[$j];
            $array += $money;
        }
        return $currentNper == 1 ? $this->nperInterest($sum - $money, $interestRate) :
            $this->nperInterest($sum - $array, $interestRate);
//        return $this->shouldInterest($sum, $interestRate, $nper, $currentNper);
        // TODO: Implement actualInterest() method.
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
        if ($currentNper == 1) {
            return $money;
        } else {
            $count = count(self::$principal);
            $data = $money;
            for ($i=0; $i<=$count; $i++) {
                $data -= self::$principal[$i];
                if ($i == $currentNper - 2) {
                    return $data;
                }
            }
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
        return $this->shouldMoney($money, $nper, $currentNper)
            + $this->shouldInterest($money, $interestRate, $nper, $currentNper);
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
