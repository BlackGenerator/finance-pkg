<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/11/23
 * Time: 14:51
 */
namespace Finance\FinanceAbstract;
use Finance\FinanceInterfaceModel\ServerQualificationDelete;
use Finance\FinanceInterfaceModel\ServerQualification as ServerQualificationInterface;
use Finance\FinanceInterfaceModel\ServerQualificationSave;
use Finance\FinanceTraitModel\ServerQualification as deleteQualificationTrait;
use Finance\FinanceTraitModel\ServerQualificationGet as getQualificationTrait;
use Finance\FinanceTraitModel\ServerQualificationSave as saveQualificationTrait;


/**
 * Class Qualification
 * @package Finance\FinanceAbstract
 */
abstract class ServerQualification implements
    ServerQualificationDelete,
    ServerQualificationInterface,
    ServerQualificationSave
{
    use deleteQualificationTrait;
    use getQualificationTrait;
    use saveQualificationTrait;
    public $model;
}