<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/4
 * Time: 10:34
 */
namespace Finance\FinanceInterfaceModel;

interface ServerQualificationSave
{
    /**
     * 保存资质需求
     * @param array $input
     * @param int $key
     * @return bool
     */
    public function saveQualification(array $input,int $key=0);
}