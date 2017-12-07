<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/1
 * Time: 17:03
 */

namespace Finance\FinanceTraitModel;

trait ServerQualificationSave
{

    /**
     * 存在则更新，否则创建，参数为关联数组
     * @param array $input
     * @return mixed
     */
    public function saveQualification(array $input) : bool
    {
        if(!empty($input['id'])){
            $id = $input['id'];
            unset($input['id']);
            $result = $this->model->updateOrCreate(['id' => $id],$input);
            if($result){
                return true;
            }
            return false;
        }
        return false;
    }
}