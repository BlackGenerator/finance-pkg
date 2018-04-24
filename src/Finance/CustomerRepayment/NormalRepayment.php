<?php
declare(strict_types=1);

namespace MiaoChe168\Finance\CustomerRepayment;

use MiaoChe168\Finance\CustomerRepaymentAbstract\BeforeInterestAbstract;
use MiaoChe168\Finance\CustomerRepaymentAbstract\EqualLimitAbstract;
use MiaoChe168\Finance\CustomerRepaymentAbstract\EqualPrincipalAbstract;
use MiaoChe168\Finance\CustomerRepaymentAbstract\FinancingEqualPrincipalAbstract;
use MiaoChe168\Finance\RepaymentTrait\ResultTrait;

/**
 * 正常还款
 * Class NormalRepayment
 * @package MiaoChe168\Finance\CustomerRepayment
 */
class NormalRepayment
{
    use ResultTrait;
    private $beforeInterest;
    private $equalPrincipal;
    private $equalLimit;
    private $financingEqualPrincipal;

    /**
     * NormalRepayment constructor.
     */
    public function __construct()
    {
        $this->beforeInterest = new class extends BeforeInterestAbstract{
        };
        $this->equalPrincipal = new class extends EqualPrincipalAbstract{
        };
        $this->equalLimit = new class extends EqualLimitAbstract{
        };
        $this->financingEqualPrincipal = new class extends FinancingEqualPrincipalAbstract{
        };
    }
}
