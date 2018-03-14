<?php
declare(strict_types=1);
namespace Finance\Util\Repayment;

use Finance\Util\Date;

class EqualPrincipal
{

    /**
     * 获取计算结果
     * @param int $money
     * @param float $interest
     * @param int $nper
     * @param int $currentNper
     * @param string $date
     * @return array|bool
     */
    public function getResult(int $money, float $interest, int $nper, int $currentNper, string $date)
    {
        if ($this->checkNper($nper, $currentNper) && $this->checkDate($date)) {
            return [
                'should_interest' => $this->shouldInterest($money, $interest, $nper, $currentNper),
                'should_money' => $this->shouldMoney($money, $nper, $currentNper),
                'actual_interest' => $this->actualInterest($money, $interest, $nper, $currentNper),
                'surplus_principal' => $this->surplusPrincipal($money, $nper, $currentNper),
                'rental' => $this->rental($money, $interest, $nper, $currentNper),
                'current_repayment_time' => $this->currentRepaymentDate($currentNper, $date),
                'next_repayment_time' => $this->nextRepaymentDate($nper, $currentNper, $date),
            ];
        } else {
            return false;
        }
    }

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
        $dateUtil = new Date();
        return !$dateUtil->verification($date) ? false : true;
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
     * @param int $nper
     * @param int $currentNper
     * @return string
     */
    private function actualInterest(int $money, float $interest, int $nper, int $currentNper)
    {
        return $this->shouldInterest($money, $interest, $nper, $currentNper);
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
            return $this->loanNperPrincipal($money, $nper);
        } else {
            return $this->loanNperPrincipal($money, $nper) + $this->nperInterest($money, $interest);
        }
    }

    /**
     * @param int $currentNper
     * @param string $date
     * @return bool|string
     */
    private function currentRepaymentDate(int $currentNper, string $date)
    {
        $dateUtil = new Date();
        return $dateUtil->dateAddMonth($date, $currentNper);
    }

    /**
     * @param int $nper
     * @param int $currentNper
     * @param string $date
     * @return bool|string
     */
    private function nextRepaymentDate(int $nper, int $currentNper, string $date)
    {
        if ($currentNper === $nper) {
            return '';
        } else {
            $dateUtil = new Date();
            return $dateUtil->dateAddMonth($date, $currentNper + 1);
        }
    }
}
