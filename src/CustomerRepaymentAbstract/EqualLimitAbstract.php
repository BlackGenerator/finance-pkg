<?php

namespace MiaoChe168\Finance\Util\CustomerRepaymentAbstract;

use MiaoChe168\Finance\Util\CheckUtilTrait;
use MiaoChe168\Finance\Util\Date;
use MiaoChe168\Finance\Util\NperInterestTrait;
use MiaoChe168\Finance\Util\RepaymentInterface;
use MiaoChe168\Finance\Util\ResultTrait;

abstract class EqualLimitAbstract implements RepaymentInterface
{
    use ResultTrait;
    protected $principal;

    public function init(array $principal)
    {
        $this->principal = $principal;
    }

//    public function getResult(int $money, float $interest, int $nper, int $currentNper, string $date)
//    {
//        return $this->checkNper($nper, $currentNper) && $this->checkDate($date) ? [
//            'should_interest' => $this->shouldInterest($money, $interest, $nper, $currentNper),
//            'should_money' => $this->shouldMoney($money, $nper, $currentNper),
//            'actual_interest' => $this->actualInterest($money, $interest, $nper, $currentNper),
//            'surplus_principal' => $this->surplusPrincipal($money, $nper, $currentNper),
//            'rental' => $this->rental($money, $interest, $nper, $currentNper),
//            'current_repayment_time' => $this->currentRepaymentDate($currentNper, $date),
//            'next_repayment_time' => $this->nextRepaymentDate($nper, $currentNper, $date),
//        ] : false;
//    }
//    public function getEqualLimit($money, $interest, $nper)
//    {
//        //等额本息
//        $nper_interest = sprintf('%.2f', $money * $interest / 100);            //第零期利息
//        $arr = $this->rand($nper);
//        for ($i = 0; $i <= $nper; $i++) {
//            if ($i == 0) {
//                $array[$i]['should_interest'] = $nper_interest;                                                                        //应还利息
//                $array[$i]['should_money'] = 0;                                                                                         //应还本金
//                $array[$i]['actual_interest'] = $nper_interest;                                                                        //实际还息
//                $array[$i]['surplus_principal'] = $money;                                                                              //剩余本金
//                $array[$i]['rental'] = $nper_interest;                                                                                   //应还总额
//            } elseif ($i == $nper) {
//                $array[$i]['should_interest'] = 0;                                                                                     //应还利息
//                $array[$i]['should_money'] = $money * $arr[$i - 1] / 100;                                                               //应还本金
//                $array[$i]['actual_interest'] = 0;                                                                                     //实际还息
//                $array[$i]['surplus_principal'] = 0;                                                                                   //剩余本金
//                $array[$i]['rental'] = $money * $arr[$i - 1] / 100;                                                                      //应还总额
//            } else {
//                $res = $this->money($arr, $i);
//                $array[$i]['should_interest'] = sprintf('%.2f', ($money - $money * $res / 100) * $interest / 100);                     //应还利息
//                $array[$i]['should_money'] = $money * $arr[$i - 1] / 100;                                                                //应还本金
//                $array[$i]['actual_interest'] = sprintf('%.2f', ($money - $money * $res / 100) * $interest / 100);                     //实际还息
//                $array[$i]['surplus_principal'] = $money - $money * $res / 100;                                                         //剩余本金
//                $array[$i]['rental'] = sprintf('%.2f', ($money - $money * $res / 100) * $interest / 100 + $money * $arr[$i - 1] / 100);  //应还总额
//            }
//            $array[$i]['current_repayment'] = $this->getNextAddMonth(time(),$i);//当期应还款时间
//        }
//        return $array;
//    }
//
//    public function rand($nper)
//    {
//        for ($x=0; $x<$nper; $x++) {
//            $arr[$x] =rand(1, 50);
//        }
//        $res = 0;
//        for ($y=0; $y<count($arr); $y++) {
//            $res += $arr[$y];
//        }
//        if ($res != 100) {
//            return $this->rand($nper);
//        } else {
//            return $arr;
//        }
//    }
//
//    public function money($arr, $i)
//    {
//        $res = 0;
//        for ($z=0; $z<$i; $z++) {
//            $res += $arr[$z];
//        }
//        return $res;
//    }
//
//    private function hh(int $money, int $nper, int $currentNper, float $interest)
//    {
//        return ($money - $money * ($this->money($this->rand($nper), $currentNper)) / 100) * $interest / 100;
//    }

    /**
     * 应还利息
     * @param int $money
     * @param float $interest
     * @param int $nper
     * @param int $currentNper
     * @return int|string
     */
    public function shouldInterest(int $money, float $interest, int $nper, int $currentNper)
    {
        if ($currentNper === 0) {
            return $this->nperInterest($money, $interest);
        } elseif ($currentNper = $nper) {
            return 0;
        } else {
            $count = count($this->principal);
            for($i=0;$i<$count;$i++){
                $money -= $this->principal[$i];
                if($i == $currentNper - 1){
                    return $this->nperInterest($money, $interest);
                }
            }
//            return sprintf('%.2f', $this->hh($money, $nper, $currentNper, $interest));
        }
    }

    /**
     * 应还本金
     * @param int $money
     * @param int $nper
     * @param int $currentNper
     * @return float|int
     */
    public function shouldMoney(int $money, int $nper, int $currentNper)
    {
        if($currentNper == 0){
            return 0;
        }else{
            $count = count($this->principal);
            for($i=0;$i<=$count;$i++){
                if($i == $currentNper - 1){
                    return $this->principal[$i];
                }
            }
        }
    }

    /**
     * 实际还息
     * @param int $money
     * @param float $interest
     * @param int $nper
     * @param int $currentNper
     * @return string
     */
    public function actualInterest(int $money, float $interest, int $nper, int $currentNper)
    {
        return $this->shouldInterest($money, $interest, $nper, $currentNper);
        // TODO: Implement actualInterest() method.
    }

    /**
     * 剩余本金
     * @param int $money
     * @param int $nper
     * @param int $currentNper
     * @return bool|float|int
     */
    public function surplusPrincipal(int $money, int $nper, int $currentNper)
    {
        if($currentNper == 0){
            return $money;
        }else{
            $count = count($this->principal);
            $data = $money;
            for($i=0;$i<=$count;$i++){
                $data -= $this->principal[$i];
                if($i == $currentNper - 1){
                    return $data;
                }
            }
        }
    }

    /**
     * 应还总额
     * @param int $money
     * @param float $interest
     * @param int $nper
     * @param int $currentNper
     * @return float|int|string
     */
    public function rental(int $money, float $interest, int $nper, int $currentNper)
    {
        return $this->shouldMoney($money, $nper, $currentNper) + $this->shouldInterest($money, $interest, $nper, $currentNper);
    }

    /**
     * 当前还款日期
     * @param int $currentNper
     * @param string $date
     * @return bool|string
     */
    public function currentRepaymentDate(int $currentNper, string $date)
    {
        return Date::dateAddMonth($date, $currentNper);
    }

    /**
     * 下期还款日期
     * @param int $nper
     * @param int $currentNper
     * @param string $date
     * @return bool|string
     */
    public function nextRepaymentDate(int $nper, int $currentNper, string $date)
    {
        return $currentNper === $nper ? '' : Date::dateAddMonth($date, $currentNper + 1);
    }
}
