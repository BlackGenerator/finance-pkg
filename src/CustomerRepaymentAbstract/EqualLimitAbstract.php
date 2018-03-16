<?php

namespace MiaoChe168\Finance\Util\CustomerRepaymentAbstract;

use MiaoChe168\Finance\Util\CheckUtilTrait;
use MiaoChe168\Finance\Util\NperInterestTrait;
use MiaoChe168\Finance\Util\RepaymentInterface;

abstract class EqualLimitAbstract implements RepaymentInterface
{
    use NperInterestTrait;
    use CheckUtilTrait;

    public function getEqualLimit($money, $interest, $nper)
    {
        //等额本息
        $nper_interest = sprintf('%.2f', $money * $interest / 100);            //第零期利息
        $arr = $this->rand($nper);
        for ($i = 0; $i <= $nper; $i++) {
            if ($i == 0) {
                $array[$i]['should_interest'] = $nper_interest;                                                                        //应还利息
                $array[$i]['should_money'] = 0;                                                                                         //应还本金
                $array[$i]['actual_interest'] = $nper_interest;                                                                        //实际还息
                $array[$i]['surplus_principal'] = $money;                                                                              //剩余本金
                $array[$i]['rental'] = $nper_interest;                                                                                   //应还总额
            } elseif ($i == $nper) {
                $array[$i]['should_interest'] = 0;                                                                                     //应还利息
                $array[$i]['should_money'] = $money * $arr[$i - 1] / 100;                                                               //应还本金
                $array[$i]['actual_interest'] = 0;                                                                                     //实际还息
                $array[$i]['surplus_principal'] = 0;                                                                                   //剩余本金
                $array[$i]['rental'] = $money * $arr[$i - 1] / 100;                                                                      //应还总额
            } else {
                $res = $this->money($arr, $i);
                $array[$i]['should_interest'] = sprintf('%.2f', ($money - $money * $res / 100) * $interest / 100);                     //应还利息
                $array[$i]['should_money'] = $money * $arr[$i - 1] / 100;                                                                //应还本金
                $array[$i]['actual_interest'] = sprintf('%.2f', ($money - $money * $res / 100) * $interest / 100);                     //实际还息
                $array[$i]['surplus_principal'] = $money - $money * $res / 100;                                                         //剩余本金
                $array[$i]['rental'] = sprintf('%.2f', ($money - $money * $res / 100) * $interest / 100 + $money * $arr[$i - 1] / 100);  //应还总额
            }
            $array[$i]['current_repayment'] = $this->getNextAddMonth(time(),$i);//当期应还款时间
        }
        return $array;
    }

    public function rand($nper)
    {
        for ($x=0; $x<$nper; $x++) {
            $arr[$x] =rand(1, 50);
        }
        $res = 0;
        for ($y=0; $y<count($arr); $y++) {
            $res += $arr[$y];
        }
        if ($res != 100) {
            return $this->rand($nper);
        } else {
            return $arr;
        }
    }

    public function money($arr, $i)
    {
        $res = 0;
        for ($z=0; $z<$i; $z++) {
            $res += $arr[$z];
        }
        return $res;
    }

    private function hh(int $money, int $nper, int $currentNper, float $interest)
    {
        return ($money - $money * ($this->money($this->rand($nper), $currentNper)) / 100) * $interest / 100;
    }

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
            return sprintf('%.2f', $this->hh($money, $nper, $currentNper, $interest));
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
        // TODO: Implement shouldMoney() method.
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
        // TODO: Implement surplusPrincipal() method.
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
        // TODO: Implement rental() method.
    }

    /**
     * 当前还款日期
     * @param int $currentNper
     * @param string $date
     * @return bool|string
     */
    public function currentRepaymentDate(int $currentNper, string $date)
    {
        // TODO: Implement currentRepaymentDate() method.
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
        // TODO: Implement nextRepaymentDate() method.
    }
}
