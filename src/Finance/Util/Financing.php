<?php
namespace Finance\Util;

class Financing
{
    public function getEqualPrincipal($money, $interest, $nper)
    {
        //等本等息
        //第一期应还本金
        $one_nper = $money-intval($money/$nper)*($nper-1);
        //非第一期应还本金
        $res_nper = intval($money-$money/$nper*($nper-1));
        //第零月利息
        $nper_interest = sprintf("%.2f", $money * $interest / 100);
        for ($i=0; $i<=$nper; $i++) {
            if ($i == 0) {
                //应还利息
                $array[$i]['should_interest'] = $nper_interest;
                //应还本金
                $array[$i]['should_money'] = 0;
                //实际还息
                $array[$i]['actual_interest'] = $nper_interest;
                //剩余本金
                $array[$i]['surplus_principal'] = 0;
                //应还总额
                $array[$i]['rental'] = $nper_interest;
            } elseif ($i == 1) {
                $array[$i]['should_interest'] = sprintf("%.2f", ($money-$one_nper) * $interest / 100);                      //应还利息
                $array[$i]['should_money'] = $one_nper;                                                                      //应还本金
                $array[$i]['actual_interest'] = sprintf("%.2f", ($money-$one_nper) * $interest / 100);                      //实际还息
                $array[$i]['surplus_principal'] = $money-$one_nper;                                                         //剩余本金
                $array[$i]['rental'] = sprintf("%.2f", (($money-$one_nper) * $interest / 100 + $one_nper));                  //应还总额
            } elseif ($i == $nper) {
                $array[$i]['should_interest'] = 0;                                                                          //应还利息
                $array[$i]['should_money'] = $res_nper;                                                                     //应还本金
                $array[$i]['actual_interest'] = 0;                                                                          //实际还息
                $array[$i]['surplus_principal'] = $money-$one_nper-$res_nper*($i-1);                                        //剩余本金
                $array[$i]['rental'] = $res_nper;                                                                             //应还总额
            } else {
                $array[$i]['should_interest'] = sprintf("%.2f", ($money-$one_nper-$res_nper*($i-1)) * $interest / 100);     //应还利息
                $array[$i]['should_money'] = $res_nper;                                                                      //应还本金
                $array[$i]['actual_interest'] = sprintf("%.2f", ($money-$one_nper-$res_nper*($i-1)) * $interest / 100);     //实际还息
                $array[$i]['surplus_principal'] = $money-$one_nper-$res_nper*($i-1);                                        //剩余本金
                $array[$i]['rental'] = sprintf("%.2f", ($money-$one_nper-$res_nper*($i-1)) * $interest / 100 + $res_nper);   //应还总额
            }
            $array[$i]['current_repayment'] = $this->getNextAddMonth(time(),$i);//当期应还款时间
        }
        return $array;
    }

    public function getBeforeInterest($money, $interest, $nper)
    {
        //先息后本
        $nper_interest = sprintf('%.2f', $money * $interest / 100);            //利息
        for ($i=0; $i<=$nper; $i++) {
            if ($i == $nper) {
                $array[$i]['should_interest'] = 0;                               //应还利息
                $array[$i]['should_money'] = $money;                              //应还本金
                $array[$i]['actual_interest'] = 0;                               //实际还息
                $array[$i]['surplus_principal'] = 0;                             //剩余本金
                $array[$i]['rental'] = $money;                                     //应还总额
            } else {
                $array[$i]['should_interest'] = $nper_interest;                  //应还利息
                $array[$i]['should_money'] = 0;                                   //应还本金
                $array[$i]['actual_interest'] = $nper_interest;                  //实际还息
                $array[$i]['surplus_principal'] = $money;                       //剩余本金
                $array[$i]['rental'] = $nper_interest;                            //应还总额
            }
            $array[$i]['current_repayment'] = $this->getNextAddMonth(time(),$i);//当期应还款时间
        }
            return $array;
    }
    /**
     *    日期-获取当月最后一天
     *  @return int
     */
    public function get_lastday($year,$month) {
        if($month==2) {
            $lastday = $this->is_leapyear($year) ? 29 : 28;
        } elseif($month==4 || $month==6 || $month==9 || $month==11) {
            $lastday = 30;
        } else {
            $lastday = 31;
        }
        return $lastday;
    }
    /**
     *    日期-是否是闰年
     *  @return int
     */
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
