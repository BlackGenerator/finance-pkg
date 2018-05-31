<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/11/23
 * Time: 14:51
 */
namespace Finance\FinanceAbstract;

use Finance\FinanceInterface\QualificationCheck;
use Finance\FinanceTrait\Qualification as QualificationTrait;
/**
 * Class Qualification
 * @package Finance\FinanceAbstract
 */
abstract class Qualification implements QualificationCheck
{
    use QualificationTrait;
    public $clientModel;
    public $serverModel;

    // /**
    //  * id索引查询
    //  * @param object $Model
    //  * @param array $param
    //  * @param int $id
    //  * @return bool
    //  */
    // public function getCustomerProgressById(object $Model, array $param, int $id)
    // {
    //     $transformer = $Model->where('id', $id)->get();
    //     if (!$transformer->isEmpty()) {
    //         return true;
    //     }
    //     return false;
    // }
    //
    // /**
    //  * 查询证件是否齐全
    //  * @param object $Model
    //  * @param array $param
    //  * @param int $id
    //  * @return bool
    //  */
    // public function getDocumentsComplete(object $Model, array $param, int $id)
    // {
    //     $transformer = $Model->where('id', $id)->where('inputtwo_sts', '1')->get();
    //     if (!$transformer->isEmpty()) {
    //         return true;
    //     }
    //     return false;
    // }
    //
    // /**
    //  * 查询风控是否通过
    //  * @param object $Model
    //  * @param array $param
    //  * @param int $id
    //  * @return bool
    //  */
    // public function getRiskPass(object $Model, array $param, $id)
    // {
    //     $transformer = $Model->where('id', $id)->where('risk_sts', '1')->get();
    //     if (!$transformer->isEmpty()) {
    //         return true;
    //     }
    //     return false;
    // }
    //
    // /**
    //  * 查询手续是否办完
    //  * @param object $Model
    //  * @param array $param
    //  * @param int $id
    //  * @return bool
    //  */
    // public function getProceduresComplete(object $Model, array $param, $id)
    // {
    //     $transformer = $Model->where('id', $id)->where('fair_sts', '1')->get();
    //     if (!$transformer->isEmpty()) {
    //         return true;
    //     }
    //     return false;
    // }
    //
    // /**
    //  * 是否确定同意放款
    //  * @param object $Model
    //  * @param array $param
    //  * @param int $id
    //  * @return bool
    //  */
    // public function getConfirmLenders(object $Model, array $param, $id)
    // {
    //     $transformer = $Model->where('id', $id)->where('releasetion_sts', '1')->get();
    //     if (!$transformer->isEmpty()) {
    //         return true;
    //     }
    //     return false;
    // }

}