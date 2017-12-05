<?php
/**
 * 服务方抽象模型
 * User: su
 * Date: 17-12-5
 * Time: 下午11:33
 */

namespace Finance\FinanceAbstractModel;
use Finance\FinanceInterfaceModel\ActivatePlan;
use Finance\FinanceInterfaceModel\AgainPlan;
use Finance\FinanceTraitModel\ActivatePlan AS ActivateTrait;
use Finance\FinanceTraitModel\AgainPlan AS AgainTrait;

class ServerPlan implements AgainPlan, ActivatePlan
{
    use ActivateTrait;
    use AgainTrait;

    public $maxPeriods = 36; // 最大可还款期数

    public $minPeriods= 3; // 最小可还款款期数

    public $interestRate= 1.79; // 利率（单位：%/月）

    public $overdueRate= 0.8; // 逾期率（单位：%/天）

    public $planModel;  // plan 模型

    // 主键
    public $key = 'id';

    // 激活标识
    public $activateFlags = [
        ['plan_status', '=', '1'],
    ];

    // 未激活标识
    public $notActivatedFlags = [
        ['plan_status', '=', '0'],
    ];

    // 续贷标识
    public $againFlags = [
        ['is_again', '=', '1'],
    ];

    // 非续贷标识
    public $notAgainFlags = [
        ['is_again', '=', '0'],
    ];




}