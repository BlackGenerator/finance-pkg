<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/4
 * Time: 10:34
 */
namespace Finance\FinanceTraitModel;

trait ServerPlanDelete
{
    /**
     * 删除方案
     * @param array $input
     * @return bool
     */
    public function destroyPlan(array $input) : bool
    {
        if ($this->planModel->where('id', $input['id'])->delete()) {
            return true;
        } else {
            return false;
        }
    }
}