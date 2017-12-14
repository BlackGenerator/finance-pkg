<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/4
 * Time: 10:34
 */
namespace Finance\FinanceInterfaceModel;

interface ServerQualification
{
    /**
     * 获取服务方全部资质需求
     * @return mixed
     */
    public function getQualification();

    /**
     * 查询服务方资质需求
     * @param int $key
     * @return mixed
     */
    public function searchQualification(int $key);

    /**
     * 删除服务方资质需求
     * @param int $key
     * @return bool
     */
    public function destroyQualification(int $key) : bool;

    /**
     * @param array $input
     * @param int $key
     * @return bool
     */
    public function saveQualification(array $input,int $key=0);
}