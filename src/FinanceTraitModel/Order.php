<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/19
 * Time: 17:02
 */

namespace Finance\FinanceTraitModel;


trait Order
{
    public $sponsor = [];
    public $processor = [];
    public $closureFlags = [];
    /**
     * 获取发起者
     * @return mixed
     */
    public function getSponsor()
    {
        return $this->sponsor;
    }

    /**
     * 获取处理人
     * @return mixed
     */
    public function getProcessor()
    {
        return $this->processor;
    }

    /**
     * 获取关闭标志
     * @return mixed
     */
    public function getClosureFlags()
    {
        return $this->closureFlags;
    }

}