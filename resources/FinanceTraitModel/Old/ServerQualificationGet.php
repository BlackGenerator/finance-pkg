<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/4
 * Time: 10:34
 */
namespace Finance\FinanceTraitModel;

trait SelectServerQualification
{
    /**
     * 获取服务方全部资质需求
     * @return mixed
     */
    public function getQualification()
    {
        $result = $this->model->paginate();
        if ($result->first()) {
            return $result;
        } else {
            return false;
        }
    }

    /**
     * 查询服务方资质需求
     * @param int $key
     * @return mixed
     */
    public function searchQualification(int $key)
    {
        $result = $this->model->findOrFail($key);
        if ($result->first()) {
            return $result;
        } else {
            return false;
        }
    }
}