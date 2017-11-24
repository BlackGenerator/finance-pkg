<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/11/23
 * Time: 14:51
 */
namespace App\Finance;

use app\Finance\FinanceInterface\QualificationRequirement;

abstract class Qualification implements QualificationRequirement
{
    /**
     * id索引查询
     */
    public function getCustomerProgressById(object $Model,array $param,$id){
        $transformer = $Model->where('id',$id)->select();
        return $transformer;
    }
    /**
     * 查询证件是否齐全
     */
    public function getDocumentsComplete(object $Model,array $param,$id){
        $transformer = $Model->where('id',$id)->where('input_two','1')->get();
        return $transformer;
    }
    /**
     * 查询风控是否通过
     */
    public function getRiskPass(object $Model,array $param,$id){

    }
    /**
     * 查询手续是否办完
     */
    public function getProceduresComplete(object $Model,array $param,$id){

    }
    /**
     * 是否确定同意放款
     */
    public function getConfirmLenders(object $Model,array $param,$id){

    }

}