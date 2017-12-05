<?php
/**
 * 回款方案实现类
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/11/21
 * Time: 17:21
 */

namespace Finance\FinanceAbstract;

/**
 * Class PlanUse
 * @package app\Finance
 */
use Finance\FinanceInterfaceModel\ServerPlanSave;
use Finance\FinanceInterfaceModel\ServerPlanGet;
use Finance\FinanceInterfaceModel\ServerPlanDelete;
use Finance\FinanceTraitModel\ServerPlanSave as ServerPlanSaveTrait;
use Finance\FinanceTraitModel\ServerPlanGet as ServerPlanGetTrait;
use Finance\FinanceTraitModel\ServerPlanDelete as ServerPlanDeleteTrait;

abstract class PlanUse implements
    ServerPlanSave,
    ServerPlanGet,
    ServerPlanDelete
{
    use ServerPlanSaveTrait;
    use ServerPlanGetTrait;
    use ServerPlanDeleteTrait;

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
    

//    /**
//     * 检查方案
//     * @param Request $request
//     * @return bool
//     */
//    public function checkPlan(Request $request) : bool
//    {
//        $data = $request->all();
//        foreach ($data as $par) {
//            if ($par['plan_periods'] > $this->maxPeriods) {
//                return false;
//            }
//            if ($par['plan_periods'] < $this->minPeriods) {
//                return false;
//            }
//            if ($par['plan_interest'] > $this->interestRate) {
//                return false;
//            }
//            if ($par['overdue_rate'] > $this->overdueRate) {
//                return false;
//            }
//            //如果存在相同的一条，就返回错误
//            if ($this->planModel->where('periods', $par['periods'])->where('type', $par['type'])
//                ->where('interest', $par['interest'])
//                ->get()
//            ) {
//                return false;
//            }
//        }
//        return true;
//    }
}
