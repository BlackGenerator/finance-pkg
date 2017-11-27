<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/11/23
 * Time: 14:51
 */
namespace Finance\FinanceAbstract;

use Finance\FinanceInterface\QualificationRequirement;

abstract class Qualification implements QualificationRequirement
{
    /**
     * id索引查询
     * @param object $model
     * @param array $param
     * @param int $key
     * @return bool
     */
    public function getCustomerProgressById(object $model, array $param, int $key)
    {
        $transformer = $model->where('id', $key)->get();
        if(!$transformer->isEmpty()){
            return true;
        }
        return false;
    }

    /**
     * 查询证件是否齐全
     * @param object $model
     * @param array $param
     * @param int $key
     * @return bool
     */
    public function getDocumentsComplete(object $model, array $param, int $key)
    {
        $transformer = $model->where('id', $key)->where('inputtwo_sts', '1')->get();
        if(!$transformer->isEmpty()){
            return true;
        }
        return false;
    }

    /**
     * 查询风控是否通过
     * @param object $model
     * @param array $param
     * @param int|null $key
     * @return bool
     */
    public function getRiskPass(object $model, array $param, int $key)
    {
        $transformer = $model->where('id', $key)->where('risk_sts', '1')->get();
        if(!$transformer->isEmpty()){
            return true;
        }
        return false;
    }
    /**
     * 查询手续是否办完
     */
    public function getProceduresComplete(object $Model, array $param, int $key)
    {
        $transformer = $Model->where('id', $key)->where('fair_sts', '1')->get();
        if(!$transformer->isEmpty()){
            return true;
        }
        return false;
    }
    /**
     * 是否确定同意放款
     */
    public function getConfirmLenders(object $Model, array $param, int $key)
    {
        $transformer = $Model->where('id', $key)->where('releasetion_sts', '1')->get();
        if(!$transformer->isEmpty()){
            return true;
        }
        return false;
    }

}