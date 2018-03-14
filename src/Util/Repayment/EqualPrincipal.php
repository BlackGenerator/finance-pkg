<?php

namespace Finance\Util\Repayment;

class EqualPrincipal
{
    public function ii($money, $interest, $nper, $time)
    {
        //等本等息
        $one_nper = $money-intval($money/$nper)*($nper-1);                 //第一期应还本金
        $res_nper = intval($money-$money/$nper*($nper-1));                 //非第一期应还本金
        $nper_interest = sprintf('%.2f', $money * $interest / 100);        //利息
        for ($i=0; $i<=$nper; $i++) {
            if ($i == 0) {
                $array[$i]['should_interest'] = $nper_interest;                               //应还利息
                $array[$i]['should_money'] = 0;                                               //应还本金
                $array[$i]['actual_interest'] = $nper_interest;                               //实际还息
                $array[$i]['surplus_principal'] = $money;                                     //剩余本金
                $array[$i]['rental'] = $nper_interest;                                          //应还总额
            } elseif ($i == 1) {
                $array[$i]['should_interest'] = $nper_interest;                                //应还利息
                $array[$i]['should_money'] = $one_nper;                                         //应还本金
                $array[$i]['actual_interest'] = $nper_interest;                                //实际还息
                $array[$i]['surplus_principal'] = $money-$one_nper;                            //剩余本金
                $array[$i]['rental'] = $nper_interest + $one_nper;                               //应还总额
            } elseif ($i == $nper) {
                $array[$i]['should_interest'] = 0;                                              //应还利息
                $array[$i]['should_money'] = $res_nper;                                         //应还本金
                $array[$i]['actual_interest'] = 0;                                             //实际还息
                $array[$i]['surplus_principal'] = $money-$one_nper-$res_nper*($i-1);           //剩余本金
                $array[$i]['rental'] = $res_nper;                                                //应还总额
            } else {
                $array[$i]['should_interest'] = $nper_interest;                                 //应还利息
                $array[$i]['should_money'] = $res_nper;                                         //应还本金
                $array[$i]['actual_interest'] = $nper_interest;                                 //实际还息
                $array[$i]['surplus_principal'] = $money-$one_nper-$res_nper*($i-1);           //剩余本金
                $array[$i]['rental'] = $nper_interest + $res_nper;                               //应还总额
            }
            $array[$i]['current_repayment_time'] = $this->date->dateAddMonth($time, $i);//当期应还款时间
            $array[$i]['next_repayment_time'] = $this->date->dateAddMonth($time, $i+1);//下期应还款时间
        }
        return $array;
    }

    /**
     * 利息
     * @param int $money
     * @param float $interest
     * @return string
     */
    private function nperInterest(int $money, float $interest)
    {
        return sprintf('%.2f', $money * $interest / 100);
    }

    /**
     * 第一期应还本金
     * @param int $money
     * @param int $nper
     * @return float|int
     */
    private function fristNperPrincipal(int $money, int $nper)
    {
        return $money-intval($money/$nper)*($nper-1);
    }

    /**
     * 非第一期应还本金
     * @param int $money
     * @param int $nper
     * @return int
     */
    private function loanNperPrincipal(int $money, int $nper):int
    {
        return intval($money-$money/$nper*($nper-1));
    }

    /**
     * 应还利息
     * @param int $money
     * @param float $interest
     * @param int $nper
     * @param int $currentNper
     * @return int|string
     */
    private function shouldInterest(int $money, float $interest, int $nper, int $currentNper)
    {
        if ($currentNper === $nper) {
            return 0;
        } else {
            return $this->nperInterest($money, $interest);
        }
    }

    /**
     * 应还本金
     * @param int $money
     * @param int $nper
     * @param int $currentNper
     * @return float|int
     */
    private function shouldMoney(int $money, int $nper, int $currentNper)
    {
        if ($currentNper === 1) {
            return $this->fristNperPrincipal($money, $nper);
        } elseif ($currentNper <= 0) {
            return 0;
        } else {
            return $this->loanNperPrincipal($money, $nper);
        }
    }

    /**
     * 实际还息
     * @param int $money
     * @param float $interest
     * @return string
     */
    private function actualInterest(int $money, float $interest)
    {
        return $this->nperInterest($money, $interest);
    }

    /**
     * 剩余本金
     * @param int $money
     * @param int $nper
     * @param int $currentNper
     * @return bool|float|int
     */
    private function surplusPrincipal(int $money, int $nper, int $currentNper)
    {
        if ($currentNper === 1) {
            return $money-$this->fristNperPrincipal($money, $nper);
        } elseif ($currentNper === 0) {
            return $money;
        } else {
            return $money
                -($this->fristNperPrincipal($money, $nper))
                -($this->loanNperPrincipal($money, $nper)*($currentNper-1));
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
    private function rental(int $money, float $interest, int $nper, int $currentNper)
    {
        if ($currentNper === 1) {
            return $this->fristNperPrincipal($money, $nper) + $this->nperInterest($money, $interest);
        } elseif ($currentNper === 0) {
            return $this->nperInterest($money, $interest);
        } elseif ($currentNper === $nper) {
            return $this->loanNperPrincipal($money, $interest);
        } else {
            return $this->loanNperPrincipal($money, $nper) + $this->nperInterest($money, $interest);
        }
    }
}
