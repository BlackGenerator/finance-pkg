<?php
/**
 * 基础客户方模型接口
 * User: Administrator
 * Date: 2017/12/18
 * Time: 17:21
 */

namespace Finance\FinanceInterfaceModel;


interface Client
{
    /**
     * 获取客户方实例
     * @return mixed
     */
    public function getClient();

}