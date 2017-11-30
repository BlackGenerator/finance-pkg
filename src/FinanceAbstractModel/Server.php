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
}
