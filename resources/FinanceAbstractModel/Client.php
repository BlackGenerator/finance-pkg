<?php
/**
 * 客户方基本信息模型
 * User: test
 * Date: 17-11-29
 * Time: 上午10:07
 */

namespace Finance\FinanceAbstractModel;

abstract class Client extends Base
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
}
