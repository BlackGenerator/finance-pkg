<?php
/**
 * 贷款订单接口
 * User: Administrator
 * Date: 2017/12/18
 * Time: 16:46
 */
namespace Finance\FinanceInterfaceModel\Order;

use Finance\FinanceInterfaceModel\Order;

interface LoanOrder extends Order
{
    /**
     * 获取贷款金额
     * @return mixed
     */
    public function getLoanAmount();

    /**
     * 获取贷款期数
     * @return mixed
     */
    public function getLoanNper();

    /**
     * 获取贷款时间
     * @return mixed
     */
    public function getLoanDate();

}