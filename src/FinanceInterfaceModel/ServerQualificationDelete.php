<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/4
 * Time: 10:34
 */
namespace Finance\FinanceInterfaceModel;

interface ServerQuaficationDelete
{
    /**
     * 删除服务方资质需求
     * @param int $key
     * @return bool
     */
    public function destroyQuafication(int $key) : bool;
}