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
        $this->planFlags = array_merge($this->planFlags, $this->againFlags);
        return $this;
    }

    /**
     * 获取非续贷标志
     * @return mixed
     */
    public function getNotAgainFlags()
    {
        $this->planFlags = array_merge($this->planFlags, $this->notAgainFlags);
        return $this;
    }

//    /**
//     * 获取可续贷方案
//     * @return mixed
//     */
//    public function getAgainPlan()
//    {
//        return $this->index()->where($this->getAgainFlags());
//    }
//
//    /**
//     * 获取非续贷方案
//     * @return mixed
//     */
//    public function getNotAgainPlan()
//    {
//        return $this->index()->where($this->getNotAgainFlags());
//    }
//
//    /**
//     * 续贷方案
//     * @return mixed
//     */
//    public function AgainPlan()
//    {
//        // TODO: Implement AgainPlan() method.
//    }
//
//    /**
//     * 取消续贷方案
//     * @return mixed
//     */
//    public function NotAgainPlan()
//    {
//        // TODO: Implement NotAgainPlan() method.
//    }

}