<?php
/**
 * 基础模型特性
 * User: su
 * Date: 17-12-6
 * Time: 上午12:00
 */

namespace Finance\FinanceTraitModel;


trait DateBase
{
    public $model;  // 模型

//    // 主键
//    public $key = 'id';

    public $flags = [];
//    /**
//     * @return mixed
//     */
//    public function getKey()
//    {
//        return $this->key;
//    }

    public function getModel()
    {
        return $this->model;
    }

    public function getFlags()
    {
        return $this->flags;
    }
}