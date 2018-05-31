<?php
/**
 * 可激活模型特性
 * User: su
 * Date: 17-12-5
 * Time: 下午11:43
 */

namespace Finance\FinanceTraitModel\Plan;


trait ActivatePlan
{
    // 激活标识
    public $activateFlags = [
        ['plan_status', '=', '1'],
    ];

    // 未激活标识
    public $notActivateFlags = [
        ['plan_status', '=', '0'],
    ];

    /**
     * 获取已激活标志
     * @return mixed
     */
    public function getActivateFlags()
    {
        $this->planFlags = array_merge($this->planFlags, $this->activateFlags);
        return $this;
    }


    /**
     * 获取未激活标志
     * @return mixed
     */
    public function getNotActivateFlags()
    {
        $this->planFlags = array_merge($this->planFlags, $this->notActivateFlags);
        return $this;
    }
    /**
     * 获取值
     *
     * @param array $array
     * @return array
     */
    public function getValue(array $array){
        foreach ($array as $value) {
            array_splice($value, 1, -1);
        }
        return $value;
    }

//    /**
//     * 获取已激活方案
//     * @return mixed
//     */
//    public function getActivatedPlan()
//    {
//        return $this->index()->where($this->getActivatedFlags());
//    }
//
//    /**
//     * 获取未激活方案
//     * @return mixed
//     */
//    public function getNotActivatedPlan()
//    {
//        return $this->index()->where($this->getNotActivatedFlags());
//    }
//
//    /**
//     * 激活方案
//     * @return mixed
//     */
//    public function ActivatePlan()
//    {
//        // TODO: Implement ActivatePlan() method.
//    }
//
//    /**
//     * 取消激活方案
//     * @return mixed
//     */
//    public function NotActivatePlan()
//    {
//        // TODO: Implement NotActivatePlan() method.
//    }

}