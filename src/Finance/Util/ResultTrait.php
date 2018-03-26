<?php
declare(strict_types=1);
namespace MiaoChe168\Finance\Util;

trait ResultTrait
{
    use CheckUtilTrait;

    /**
     * 获取计算结果
     * @param string $plan
     * @param int $money
     * @param float $interest
     * @param int $nper
     * @param int $currentNper
     * @param string $date
     * @return array|bool
     */
    public function getResult(string $plan, int $money, float $interest, int $nper, int $currentNper, string $date, array $principal = null)
    {
        if($plan == 'equalLimit'){
            $this->$plan->init($principal);
        }
        return $this->checkPlan($plan) && $this->checkNper($nper, $currentNper) && $this->checkDate($date) ? [
            'shouldInterest' => $this->$plan->shouldInterest($money, $interest, $nper, $currentNper),
            'shouldMoney' => $this->$plan->shouldMoney($money, $nper, $currentNper),
            'surplusInterest' => $this->$plan->surplusInterest($money, $interest, $nper, $currentNper),
            'surplusPrincipal' => $this->$plan->surplusPrincipal($money, $nper, $currentNper),
            'rental' => $this->$plan->rental($money, $interest, $nper, $currentNper),
            'currentRepaymentDate' => $this->$plan->currentRepaymentDate($currentNper, $date),
            'nextRepaymentDate' => $this->$plan->nextRepaymentDate($nper, $currentNper, $date),
        ] : false;
    }
}
