<?php
/**
 * 可续贷模型特性
 * User: su
 * Date: 17-12-5
 * Time: 下午11:42
 */

namespace Finance\FinanceTraitModel\Plan;

trait AgainPlan
{
    // 续贷标识
    public $againFlags = [
        ['is_again', '=', '1'],
    ];

    // 非续贷标识
    public $notAgainFlags = [
        ['is_again', '=', '0'],
    ];
    /**
     * 获取可续贷标志
     * @return mixed
     */
    public function getAgainFlags()
    {
        $this->plan = array_merge($this->plan, $this->againFlags);
        return $this;
    }

    /**
     * 获取非续贷标志
     * @return mixed
     */
    public function getNotAgainFlags()
    {
        $this->plan = array_merge($this->plan, $this->notAgainFlags);
        return $this;
    }
}