<?php
declare(strict_types=1);
namespace MiaoChe168\Finance\CustomerRepaymentAbstract;

use MiaoChe168\Finance\RepaymentTrait\CheckPrincipalTrait;
use MiaoChe168\Finance\RepaymentTrait\NperInterestTrait;
use MiaoChe168\Finance\RepaymentTrait\RepaymentDateTrait;
use MiaoChe168\Finance\RepaymentInterface\RepaymentInterface;

abstract class EqualLimitAbstract implements RepaymentInterface
{
    use NperInterestTrait;
    use RepaymentDateTrait;
    use CheckPrincipalTrait;
    protected static $principal;

    /**
     * @param array $principal
     */
    public function init(array $principal)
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
     * @return float
     */
    public function surplusInterest(int $money, float $interestRate, int $nper, int $currentNper):float
    {
        $data = $money;
        $sum = $money;
        $count = count(self::$principal);
        for ($i=0; $i<$count-1; $i++) {
            $data -= self::$principal[$i];
            $sum += $data;
        }

        return $this->nperInterest($sum, $interestRate);

//        $array = $money;
//        for ($j=0; $j<$currentNper-1; $j++) {
//            $money -= self::$principal[$j];
//            $array += $money;
//        }
//        return $currentNper == 1 ? $this->nperInterest($sum - $money, $interestRate) :
//            $this->nperInterest($sum - $array, $interestRate);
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
//        if ($currentNper == 1) {
//            return $money;
//        } else {
//            $count = count(self::$principal);
//            $data = $money;
//            for ($i=0; $i<=$count; $i++) {
//                $data -= self::$principal[$i];
//                if ($i == $currentNper - 2) {
//                    return $data;
//                }
//            }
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
        return $this->shouldMoney($money, $nper, $currentNper)
            + $this->shouldInterest($money, $interestRate, $nper, $currentNper);
    }
}
