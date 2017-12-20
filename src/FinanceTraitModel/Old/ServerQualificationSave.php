<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/1
 * Time: 17:03
 */

namespace Finance\FinanceTraitModel;

trait SaveServerQualificationSave
{

    /**
     * 保存资质需求
     * 存在则更新，否则创建，参数为关联数组
     * @param array $input
     * @param int $key
     * @return bool
     */
    public function saveQualification(array $input,int $key=0)
    {
        if(!empty($input)){
            $result = $this->model->updateOrCreate(['id' => $key],$input);
            if($result){
                return true;
            }
            return false;
        }
        return false;
    }
}