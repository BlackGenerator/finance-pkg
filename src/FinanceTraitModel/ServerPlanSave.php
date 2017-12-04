<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/1
 * Time: 17:03
 */

namespace Finance\FinanceTraitModel;

trait ServerPlanSave
{

    /**
     * 设置更新方案
     * @param array $input
     * @return mixed
     */
    public function updatePlan(array $input) : bool
    {
        if(!empty($input['id'])){
            $plans = $this->planModel->find($input['id']);
            $data = $input;
            unset($data['id']);
            foreach($data as $k=>$v){
                $plans->$k = $v;
            }
            $result = $plans->save();
        }else{
            foreach($input as $k=>$v){
                $this->planModel->$k = $v;
            }
            $result = $this->planModel->save();
        }
        return $result;
    }

}