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
    /**
     * @return mixed
     */
    public function getKey()
    {
        return $this->key;
    }

    public function getModel()
    {
        return $this->model;
    }
}