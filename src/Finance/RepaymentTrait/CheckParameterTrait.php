<?php
declare(strict_types=1);
namespace MiaoChe168\Finance\RepaymentTrait;

use MiaoChe168\Finance\Exceptions\InvalidDateException;
use MiaoChe168\Finance\Exceptions\InvalidParameterException;


use MiaoChe168\Finance\Util\DateTrait;

trait CheckParameterTrait
{
    use DateTrait;

    /**
     * 检查期数
     * @param int $nper
     * @param int $currentNper
     * @return bool
     * @throws InvalidParameterException
     */
    private function checkNper(int $nper, int $currentNper):bool
    {
        if (($nper <= 0 || $currentNper < 0) || ($currentNper > $nper)) {
            throw new InvalidParameterException('Invalid Parameter for Nper !');
        } else {
            return true;
        }
    }

    /**
     * 检查日期
     * @param string $date
     * @return bool
     * @throws InvalidDateException
     */
    private function checkDate(string $date):bool
    {
        if (!$this->verification($date)) {
            throw new InvalidDateException('Invalid Parameter for Date !');
        } else {
            return true;
        }
    }

    /**
     * 检查方案
     * @param string $plan
     * @return bool
     * @throws InvalidParameterException
     */
    protected function checkPlan(string $plan):bool
    {
        if ('beforeInterest' !== $plan
            && 'equalPrincipal' !== $plan
            && 'equalLimit' !== $plan
            && $plan !== 'financingEqualPrincipal') {
            throw new InvalidParameterException('Invalid Parameter for Plan !');
        } else {
            return true;
        }
    }
}
