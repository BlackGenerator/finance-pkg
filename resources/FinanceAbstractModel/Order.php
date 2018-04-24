<?php
/**
 * Created by PhpStorm.
 * User: test
 * Date: 17-11-29
 * Time: 下午4:35
 */

namespace Finance\FinanceAbstractModel;

class Order extends Base
{
    /**
     * 主键
     * @var string $key
     */
    protected $key;

    /**
     * 贷款金额
     * @var string $money
     */
    protected $money;

    /**
     * 期数
     * @var string $nper
     */
    protected $nper;

    /**
     * 方案
     * @var string $plan
     */
    protected $plan;

    /**
     * 时间
     * @var string $date
     */
    protected $date;
}
