<?php
declare(strict_types=1);
namespace MiaoChe168\Finance\RepaymentTrait;

use MiaoChe168\Finance\Exceptions\InvalidDateException;


use MiaoChe168\Finance\Util\DateTrait;

trait RepaymentDateTrait
{
    use DateTrait;

    /**
     * 当前还款日期
     * @param int $currentNper
     * @param string $date
     * @return bool|string
     * @throws InvalidDateException
     */
    public function currentRepaymentDate(int $currentNper, string $date)
    {
        return $this->dateAddMonth($date, $currentNper);
    }

    /**
     * 下期还款日期
     * @param int $nper
     * @param int $currentNper
     * @param string $date
     * @return bool|string
     * @throws InvalidDateException
     */
    public function nextRepaymentDate(int $nper, int $currentNper, string $date)
    {
        return $currentNper === $nper ? '' : $this->dateAddMonth($date, $currentNper + 1);
    }
}
