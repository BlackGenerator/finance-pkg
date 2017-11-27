<?php
/**
 * 还款详情
 * Date: 17-11-27
 * Time: 上午11:14
 */

namespace Finance\FinanceAbstract;

abstract class RepaymentDetail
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

    /**
     * @param object $model
     */
    public function setModel(object $model)
    {
        $this->model = $model;
    }

}
