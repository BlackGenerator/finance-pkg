<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/11/23
 * Time: 10:32
 * 资质要求接口
 */
namespace Finance\FinanceInterface;

/**
 * Interface QualificationRequirement
 * @package Finance\FinanceInterface
 */
interface QualificationRequirement
{
    /**
     * id索引查询
     * @param object $model
     * @param array $param
     * @param $key
     * @return
     */
    public function getCustomerProgressById(object $model, array $param, int $key);

    /**
     * 查询证件是否齐全
     * @param object $model
     * @param array $param
     * @param int $key
     * @return
     */
    public function getDocumentsComplete(object $model, array $param, int $key);

    /**
     * 查询风控是否通过
     * @param object $model
     * @param array $param
     * @param int $key
     * @return
     */
    public function getRiskPass(object $model, array $param, $key);



}