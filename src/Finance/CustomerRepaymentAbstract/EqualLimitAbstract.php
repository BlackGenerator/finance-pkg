<?php

namespace MiaoChe168\Finance\CustomerRepaymentAbstract;

use MiaoChe168\Finance\Util\Date;
use MiaoChe168\Finance\Util\NperInterestTrait;
use MiaoChe168\Finance\Util\RepaymentInterface;

abstract class EqualLimitAbstract implements RepaymentInterface
{
    use NperInterestTrait;
    protected $principal;

    public function init(array $principal)
    {
        $this->principal = $principal;
    }

    /**
     * 应还利息
     * @param int $money
     * @param float $interest
     * @param int $nper
     * @param int $currentNper
     * @return int|string
     */
    public function shouldInterest(int $money, float $interest, int $nper, int $currentNper)
    {
        if ($currentNper == 1) {
            return $this->nperInterest($money - $this->principal[$currentNper - 1], $interest);
        } elseif ($currentNper == $nper) {
            return 0;
        } else {
            $count = count($this->principal);
            for ($i=0; $i<$count; $i++) {
                $money -= $this->principal[$i];
                if ($i == $currentNper - 1) {
                    return $this->nperInterest($money, $interest);
                }
            }
//            return sprintf('%.2f', $this->hh($money, $nper, $currentNper, $interest));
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
            return $this->principal[$currentNper - 1];
        } else {
            $count = count($this->principal);
            for ($i=0; $i<=$count; $i++) {
                if ($i == $currentNper - 1) {
                    return $this->principal[$i];
                }
            }
        }
    }

    /**
     * 剩余利息
     * @param int $money
     * @param float $interest
     * @param int $nper
     * @param int $currentNper
     * @return string
     */
    public function surplusInterest(int $money, float $interest, int $nper, int $currentNper):string
    {
        $data = $money;
        $sum = $money;
        $count = count($this->principal);
        for ($i=0; $i<$count-1; $i++) {
            $data -= $this->principal[$i];
            $sum += $data;
        }

//        $array = $money;
//        for ($j=0; $j<$currentNper-1; $j++) {
//            $money -= $this->principal[$j];
//            $array += $money;
//        }

        return $this->nperInterest($sum, $interest);

//        return $currentNper == 1 ? $this->nperInterest($sum - $money, $interest) :
//            $this->nperInterest($sum - $array, $interest);
//        return $this->shouldInterest($sum, $interest, $nper, $currentNper);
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
//        if ($currentNper == 1) {
//            return $money;
//        } else {
//            $count = count($this->principal);
//            $data = $money;
//            for ($i=0; $i<=$count; $i++) {
//                $data -= $this->principal[$i];
//                if ($i == $currentNper - 2) {
//                    return $data;
//                }
//            }

        return $money;
    }

    /**
     * 应还总额
     * @param int $money
     * @param float $interest
     * @param int $nper
     * @param int $currentNper
     * @return float|int|string
     */
    public function rental(int $money, float $interest, int $nper, int $currentNper)
    {
        return $this->shouldMoney($money, $nper, $currentNper)
            + $this->shouldInterest($money, $interest, $nper, $currentNper);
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
