<?php
declare(strict_types=1);
namespace MiaoChe168\Finance\Util;

trait CheckUtilTrait
{
    /**
     * 检查期数
     * @param int $nper
     * @param int $currentNper
     * @return bool
     */
    private function checkNper(int $nper, int $currentNper):bool
    {
        return $nper <= 0 || $currentNper < 0 ? false : ($currentNper > $nper ? false : true);
    }

    /**
     * 检查日期
     * @param string $date
     * @return bool
     */
    private function checkDate(string $date):bool
    {
        return !Date::verification($date) ? false : true;
    }

    /**
     * 检查方案
     * @param string $plan
     * @return bool
     */
    protected function checkPlan(string $plan):bool
    {
        return $plan === 'beforeInterest' || $plan === 'equalPrincipal' || $plan === 'equalLimit' || $plan === 'financingEqualPrincipal' ? true : false;
    }
}
