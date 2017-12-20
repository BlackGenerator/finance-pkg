<?php
/**
 * 基础客户方模型特性
 * User: Administrator
 * Date: 2017/12/18
 * Time: 17:41
 */

namespace Finance\FinanceTraitModel;


trait Client
{
    public $client = [];

    public function getClient()
    {
        return $this->client;
    }

}