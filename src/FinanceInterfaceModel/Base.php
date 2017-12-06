<?php
/**
 * 基础模型接口
 * User: su
 * Date: 17-12-5
 * Time: 下午11:59
 */

namespace Finance\FinanceInterfaceModel;


interface Base
{
    /**
     * @return mixed
     */
    public function getKey();

    /**
     * @return mixed
     */
    public function getModel();
}
