<?php
/**
 * 服务方基本信息模型接口
 * User: test
 * Date: 17-12-1
 * Time: 下午4:30
 */

namespace FinanceInterfaceModel;

interface Server
{
    /**
     * 获取主键
     * @return string
     */
    public function getKey(): string;

    /**
     * 设置主键
     * @param string $key
     */
    public function setKey(string $key);

    /**
     * 获取客户名
     * @return string
     */
    public function getName(): string;

    /**
     * 设置客户名
     * @param string $name
     */
    public function setName(string $name);

    /**
     * 获取方案
     * @return array
     */
    public function getPlan(): array;

    /**
     * 设置方案
     * @param array $plan
     */
    public function setPlan(array $plan);
}
