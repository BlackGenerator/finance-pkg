<?php
/**
 * 基础方案模型特性
 * User: su
 * Date: 17-12-6
 * Time: 上午12:00
 */

namespace Finance\FinanceTraitModel;


trait Plan
{
    public $plan = [];

    public function getPlan()
    {
        return $this->plan;
    }
}