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
     * 根据 ID 获取单个数据
     * @param int $key
     * @return mixed
     */
    public function show(int $key)
    {

        return $this->model->findOrFail($key);
    }

    /**
     * 索引模型
     * @return mixed
     */
    public function index()
    {
        return $this->model->page();
    }

    /**
     * 存储记录
     * @return mixed
     */
    public function store()
    {
        return $this->model->store();
    }

    /**
     * 修改记录
     * @return mixed
     */
    public function modify()
    {
        return $this->model->save();
    }

    /**
     * 更新记录
     * @return mixed
     */
    public function update()
    {
        return $this->model->update();
    }

    /**
     * 获取记录的某个或多个字段
     * @param int $key
     * @param array $field
     * @return mixed
     */
    public function getFieldByKey(int $key, array $field = [])
    {
        return $this->model->findOrFail($key)->get($field);
    }

    /**
     * @return mixed
     */
    public function getModel()
    {
        return $this->model;
    }

    /**
     * @param mixed $model
     */
    public function setModel(object $model)
    {
        $this->model = $model;
    }
}
