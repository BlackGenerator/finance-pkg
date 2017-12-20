<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/4
 * Time: 10:34
 */
namespace Finance\FinanceTraitModel;

trait DelServerQualification
{

    /**
     * 删除服务方资质需求
     * @param int $key
     * @return bool
     */
    public function destroyQualification(int $key) : bool
    {
        if ($this->model->where('id', $key)->delete()) {
            return true;
        } else {
            return false;
        }
    }
}