<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/11/23
 * Time: 14:51
 */
namespace Finance\FinanceAbstract;
use Finance\FinanceInterfaceModel\ServerQuaficationDelete;
use Finance\FinanceInterfaceModel\ServerQuaficationGet;
use Finance\FinanceInterfaceModel\ServerQuaficationSave;
use Finance\FinanceTraitModel\ServerQualificationDelete as deleteQualificationTrait;
use Finance\FinanceTraitModel\ServerQualificationGet as getQualificationTrait;
use Finance\FinanceTraitModel\ServerQualificationSave as saveQualificationTrait;


/**
 * Class Qualification
 * @package Finance\FinanceAbstract
 */
abstract class ServerQualification implements
    ServerQuaficationGet,
    ServerQuaficationDelete,
    ServerQuaficationSave
{
    use deleteQualificationTrait;
    use getQualificationTrait;
    use saveQualificationTrait;
    protected $Model;
    
}