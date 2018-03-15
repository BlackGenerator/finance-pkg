<?php
declare(strict_types=1);
namespace MiaoChe168\Finance\Util;

use MiaoChe168\Finance\Util\Date;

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
}
