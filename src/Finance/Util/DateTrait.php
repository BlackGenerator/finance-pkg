<?php
declare(strict_types=1);
namespace MiaoChe168\Finance\Util;

use MiaoChe168\Finance\Exceptions\InvalidDateException;

trait DateTrait
{
    /**
     * @param string $date
     * @param string $delimiter
     * @return array
     */
    private static function dateStringToArray(string $date, string $delimiter = '-'):array
    {
        return explode($delimiter, $date);
    }

    /**
     * @param string $date
     * @param string $delimiter
     * @return bool
     */
    public static function verification(string $date, string $delimiter = '-'):bool
    {
        $dateArray = self::dateStringToArray($date, $delimiter);
        return checkdate($dateArray[1], $dateArray[2], $dateArray[0]);
    }

    /**
     * 获取30天后的日期
     * @param string $date
     * @param int $number
     * @return false|string
     * @throws InvalidDateException
     */
    public static function dateAddMonth(string $date, int $number)
    {
        if (!self::verification($date)) {
            throw new InvalidDateException();
        } else {
            if ($number <= 0) {
                return $date;
            } else {
                return date('Y-m-d', strtotime('+' . (30 * $number) . ' day', strtotime($date)));
            }
        }
    }

    /**
     * 获取非零整数天后的日期
     * @param string $date
     * @param int $number
     * @return false|string
     * @throws InvalidDateException
     */
    public static function dateAddDays(string $date, int $number)
    {
        if (!self::verification($date)) {
            throw new InvalidDateException();
        } else {
            if ($number <= 0) {
                return $date;
            } else {
                return date('Y-m-d', strtotime('+' . $number . ' day', strtotime($date)));
            }
        }
    }
}
