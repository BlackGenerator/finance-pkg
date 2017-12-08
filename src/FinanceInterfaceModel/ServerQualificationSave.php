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
     * @param array $input
     * @param int $key
     * @return bool
     */
    public function saveQualification(array $input,int $key=0);
}