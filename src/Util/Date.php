<?php
namespace Finance\Util;

class Date
{
    public function is_leapyear($year) {
        return date('L', $year);
    }
    public function getNextAddMonth($date,$number){//获取当前时间加一个月天数
        //$date = '2017-1-31';
        //$number = 1;
        $year = date("Y",$date);
        $month = date("m",$date);
        $day = date("d",$date);
        $max = date("t",$date);
        $add = $month+$number;
        if($add > 12){
            $add = $add - 12;
            $year = $year + 1;
            if($add > 12){
                $add = $add - 12;
                $year = $year + 1;
            }
        }
        $lastday = $this->get_lastday($year,$add);
        $newdate = "$year"."-$add-"."$day";
        if($day > $lastday){
            $newdate = "$year"."-$add-"."$lastday";
        }
        return $newdate;
    }
}
