<?php
/**
 * 服务方基本信息模型
 * User: test
 * Date: 17-11-29
 * Time: 下午2:54
 */

namespace Finance\FinanceAbstractModel;

class Server extends Base
{
    /**
     * 主键
     * @var string $key
     */
    protected $key;
    /**
     * 客户名
     * @var string $name
     */
    protected $name;

    /**
     * 方案
     * @var array $plan
     */
    protected $plan;

    /**
     * @return string
     */
    public function getKey(): string
    {
        return $this->key;
    }

    /**
     * @param string $key
     */
    public function setKey(string $key)
    {
        $this->key = $key;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param string $name
     */
    public function setName(string $name)
    {
        $this->name = $name;
    }

    /**
     * @return array
     */
    public function getPlan(): array
    {
        return $this->plan;
    }

    /**
     * @param array $plan
     */
    public function setPlan(array $plan)
    {
        $this->plan = $plan;
    }
}
