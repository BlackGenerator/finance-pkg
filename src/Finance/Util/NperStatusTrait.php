<?php
declare(strict_types=1);
namespace MiaoChe168\Finance\Util;

trait NperStatusTrait
{
    private static $status;
    private static function getNperStatus(int $nper, int $currentNper):string
    {
        if ($currentNper !== $nper) {
            if ($currentNper !== 1) {
                if ($currentNper === 0) {
                    return self::$status = 'zero';
                } else {
                    return self::$status = '';
                }
            } else {
                return self::$status = 'first';
            }
        } else {
            return self::$status = 'equal';
        }
    }
}
