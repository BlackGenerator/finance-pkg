<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/4
 * Time: 10:34
 */
namespace Finance\FinanceInterfaceModel;

interface ServerQuaficationGet
{
    /**
     * 获取服务方全部资质需求
     * @return mixed
     */
    public function getQuafication(array $input);

    /**
     * 查询服务方资质需求
     * @param int $key
     * @return mixed
     */
    public function searchQuafication(int $key);
}