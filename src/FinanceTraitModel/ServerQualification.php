<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/4
 * Time: 10:34
 */
namespace Finance\FinanceTraitModel;

trait ServerQualification
{
    /**
     * 获取所有方案
     * @return mixed
     */
    public function getQualification()
    {
        $result = $this->model->paginate();
        if ($result->first()) {
            return $result;
        } else {
            return false;
        }
    }

    /**
     * 查询方案
     * @param int $key
     * @return mixed
     */
    public function searchQualification(int $key)
    {
        $result = $this->model->findOrFail($key);
        if ($result->first()) {
            return $result;
        } else {
            return false;
        }
    }

    /**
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

    /**
     * 删除方案
     * @param int $key
     * @return bool
     */
    public function destroyQualification(int $key) : bool
    {
        if ($this->model->where('id', $key)->delete()) {
            return true;
        } else {
            return false;
        }
    }
}