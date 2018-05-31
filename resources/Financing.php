<?php
namespace Finance\Util;

class Financing
{
    protected $date;

    public function __construct(Date $date)
    {
        $this->date = $date;
    }

    public function getEqualPrincipal($money, $interest, $nper, $time)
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
            $array[$i]['current_repayment_time'] = $this->getNextAddMonth(strtotime($time),$i);//当期应还款时间
            $array[$i]['next_repayment_time'] = $this->getNextAddMonth(strtotime($time),($i+1));//下期应还款时间
        }
        return $array;
    }

    public function getBeforeInterest($money, $interest, $nper, $time)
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
            $array[$i]['current_repayment_time'] = $this->getNextAddMonth(strtotime($time),$i);//当期应还款时间
            $array[$i]['next_repayment_time'] = $this->getNextAddMonth(strtotime($time),($i+1));//下期应还款时间
        }
            return $array;
    }
}
