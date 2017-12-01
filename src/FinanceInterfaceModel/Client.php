<?php
/**
 * 客户方基本信息模型接口
 * User: test
 * Date: 17-11-29
 * Time: 上午10:07
 */

namespace Finance\FinanceInterfaceModel;

interface Client
{
    /**
     * 获取主键
     * @return string
     */
    public function getKey(): string;


    /**
     * 获取客户方名称
     * @return string
     */
    public function getName(): string;

    /**
     * 设置主键
     * @return string
     */
    public function setKey(): string;
}
