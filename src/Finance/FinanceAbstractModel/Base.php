<?php
/**
 * 基础模型类
 * User: test
 * Date: 17-11-29
 * Time: 上午10:02
 */

namespace Finance\FinanceAbstractModel;

abstract class Base
{
    protected $model;

    /**
     * @return object
     */
    public function getModel()
    {
        return $this->model;
    }

    /**
     * 根据 ID 获取单个数据
     * @param int $key
     * @return mixed
     */
    public function show(int $key)
    {

        return $this->model->findOrFail($key);
    }

    public function store()
    {
        return $this->model->store();
    }

    public function modify()
    {
        return $this->model->save();
    }

    /**
     * @param object $model
     */
    public function setModel(object $model)
    {
        $this->model = $model;
    }

}
