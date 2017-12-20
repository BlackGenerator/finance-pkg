<?php
/**
 * 基础订单模型接口
 * User: Administrator
 * Date: 2017/12/18
 * Time: 16:24
 */

namespace Finance\FinanceInterfaceModel;


interface Order
{

    /**
     * 获取发起者
     * @return mixed
     */
    public function getSponsor();

    /**
     * 获取处理人
     * @return mixed
     */
    public function getProcessor();

    /**
     * 获取关闭标志
     * @return mixed
     */
    public function getClosureFlags();

}