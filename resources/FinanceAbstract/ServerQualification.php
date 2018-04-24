<?php
/**贷款方资质要求
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/11/23
 * Time: 14:51
 */
namespace Finance\FinanceAbstract;
use Finance\FinanceInterfaceModel\ServerQualificationDelete;
use Finance\FinanceInterfaceModel\ServerQualificationGet;
use Finance\FinanceInterfaceModel\ServerQualificationSave;
use Finance\FinanceTraitModel\SelectServerQualification;
use Finance\FinanceTraitModel\SaveServerQualificationSave;
use Finance\FinanceTraitModel\DelServerQualification;


/**
 * Class Qualification
 * @package Finance\FinanceAbstract
 */
abstract class ServerQualification implements
    ServerQualificationDelete,
    ServerQualificationGet,
    ServerQualificationSave
{
    use SelectServerQualification;
    use SaveServerQualificationSave;
    use DelServerQualification;
    public $model;
}