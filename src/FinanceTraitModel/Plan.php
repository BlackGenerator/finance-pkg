<?php
/**
 * 基础模型特性
 * User: su
 * Date: 17-12-6
 * Time: 上午12:00
 */

namespace Finance\FinanceTraitModel;


trait Plan
{
    public $planModel;  // 模型

//    // 主键
//    public $key = 'id';

    public $planFlags = [];
//    /**
//     * @return mixed
//     */
//    public function getKey()
//    {
//        return $this->key;
//    }

    public function getPlanModel()
    {
        return $this->planModel;
    }

    public function getPlanFlags()
    {
        return $this->planFlags;
    }
}