<?php

namespace MiaoChe168\Finance\Util;

trait NperInterestTrait
{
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
}
