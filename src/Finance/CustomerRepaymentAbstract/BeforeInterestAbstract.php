<?php
declare(strict_types=1);
namespace MiaoChe168\Finance\CustomerRepaymentAbstract;

use MiaoChe168\Finance\Util\Date;
use MiaoChe168\Finance\Util\CheckUtilTrait;
use MiaoChe168\Finance\Util\NperInterestTrait;
use MiaoChe168\Finance\Util\RepaymentInterface;

abstract class BeforeInterestAbstract implements RepaymentInterface
{
    use NperInterestTrait;
    use CheckUtilTrait;

    /**
     * 应还利息
     * @param int $money
     * @param float $interestRate
     * @param int $nper
     * @param int $currentNper
     * @return int|string
     */
    public function shouldInterest(int $money, float $interestRate, int $nper, int $currentNper)
    {
        return $nper === $currentNper ? 0 : $this->nperInterest($money, $interestRate);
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
        return $nper === $currentNper ? $money : 0;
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
        return ($nper - $currentNper) *  $this->nperInterest($money, $interestRate);
    }

    /**
     * 剩余本金
     * @param int $money
     * @param int $nper
     * @param int $currentNper
     * @return int
     */
    public function surplusPrincipal(int $money, int $nper, int $currentNper)
    {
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
        return $nper === $currentNper ? $money : $this->nperInterest($money, $interestRate);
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
