<?php

namespace MiaoChe168\Finance\Util;

use Finance\Util\Date;

trait CheckUtil
{
    /**
     * 检查期数
     * @param int $nper
     * @param int $currentNper
     * @return bool
     */
    private function checkNper(int $nper, int $currentNper):bool
    {
        return $nper > 0 && $currentNper >= 0 ? ($currentNper > $nper ? (false) : (true)) : false;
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
