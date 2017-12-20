<?php
/**
 * 客户方贷款订单模型抽象
 * User: Administrator
 * Date: 2017/12/18
 * Time: 17:05
 */

namespace Finance\FinanceAbstractModel;

use Finance\FinanceInterfaceModel\Client;
use Finance\FinanceInterfaceModel\Order\LoanOrder;
use Finance\FinanceInterfaceModel\Plan;
use Finance\FinanceTraitModel\Plan as PlanTrait;
use Finance\FinanceTraitModel\Client as ClientTrait;
use Finance\FinanceTraitModel\Order as OrderTrait;
use Finance\FinanceTraitModel\Order\LoanOrder as LoanOrderTrait;

abstract class ClientLoanOrder implements Plan, Client, LoanOrder
{
    use PlanTrait;
    use ClientTrait;
    use OrderTrait;
    use LoanOrderTrait;

    // TODO 这里覆盖模型需要使用的属性和方法

}