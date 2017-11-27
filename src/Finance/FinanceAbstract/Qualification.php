<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/11/23
 * Time: 14:51
 * 资质要求类
 */
namespace Finance\FinanceAbstract;

use Finance\FinanceInterface\QualificationRequirement;

abstract class Qualification implements QualificationRequirement
{
    /**
     * id索引查询
     */
    public function getCustomerProgressById(object $Model, array $param, int $id = null)
    {
        $transformer = $Model->where('id',$id)->get();
        if(!$transformer->isEmpty()){
            return true;
        }
        return false;
    }
    /**
     * 查询证件是否齐全
     */
    public function getDocumentsComplete(object $Model, array $param, int $id = null)
    {
        $transformer = $Model->where('id',$id)->where('inputtwo_sts','1')->get();
        if(!$transformer->isEmpty()){
            return true;
        }
        return false;
    }
    /**
     * 查询风控是否通过
     */
    public function getRiskPass(object $Model, array $param, $id)
    {
        $transformer = $Model->where('id',$id)->where('risk_sts','1')->get();
        if(!$transformer->isEmpty()){
            return true;
        }
        return false;
    }
    /**
     * 查询手续是否办完
     */
    public function getProceduresComplete(object $Model, array $param, $id)
    {
        $transformer = $Model->where('id',$id)->where('fair_sts','1')->get();
        if(!$transformer->isEmpty()){
            return true;
        }
        return false;
    }
    /**
     * 是否确定同意放款
     */
    public function getConfirmLenders(object $Model, array $param, $id)
    {
        $transformer = $Model->where('id',$id)->where('releasetion_sts','1')->get();
        if(!$transformer->isEmpty()){
            return true;
        }
        return false;
    }

}