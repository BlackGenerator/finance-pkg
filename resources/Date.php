<?php
namespace MiaoChe168\Finance\Util;

use MiaoChe168\Finance\Exceptions\InvalidDateException;

class Date
{
    public static function dateStringToArray(string $date, string $delimiter = '-')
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

    /**
     *  日期-获取当月最后一天
     *  @return int
     */
    public function get_lastDay($year, $month)
    {
        if ($month==2) {
            $lastDay = $this->is_leapYear($year) ? 29 : 28;
        } elseif ($month==4 || $month==6 || $month==9 || $month==11) {
            $lastDay = 30;
        } else {
            $lastDay = 31;
        }
        return $lastDay;
    }

    /**
     * 日期-是否是闰年
     * @param $year
     * @return false|string
     */
    public function is_leapYear($year)
    {
        return date('L', $year);
    }

    /**
     * 获取当前时间加一个月天数
     * @param $date
     * @param $number
     * @return string
     */
    public function getNextAddMonth($date, $number)
    {
        //$date = '2017-1-31';
        //$number = 1;
        $year = date("Y", strtotime($date));
        $month = date("m", strtotime($date));
        $day = date("d", strtotime($date));
        $max = date("t", strtotime($date));
        $add = $month+$number;
        if ($add > 12) {
            $add = $add - 12;
            $year = $year + 1;
            if ($add > 12) {
                $add = $add - 12;
                $year = $year + 1;
            }
        }
        $lastDay = $this->get_lastDay($year, $add);
        $newDate = "$year"."-$add-"."$day";
        if ($day > $lastDay) {
            $newDate = "$year"."-$add-"."$lastDay";
        }
        return $newDate;
    }

    /**
     * @param $date
     * @return false|string
     */
    public function getNextSubDay($date)
    {
//获取当前时间减一天的时间
        $newDate = date('Y-m-d', strtotime("$date -1 day"));
        return $newDate;
    }

    /**
     * 合并上面两个计算当月最后一天的方法
     * @param $date
     * @param $number
     * @return false|string
     */
    public function getShouldDate($date, $number)
    {
        $shouldDate = $this->getNextAddMonth($date, $number);
        $shouldDate = $this->getNextSubDay($shouldDate);
        return $shouldDate;
    }
}
