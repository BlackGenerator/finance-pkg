<?php
declare(strict_types=1);
namespace MiaoChe168\Finance\CustomerRepayment;

use MiaoChe168\Finance\Util\CustomerRepaymentAbstract\BeforeInterestAbstract;
use MiaoChe168\Finance\Util\CustomerRepaymentAbstract\EqualLimitAbstract;
use MiaoChe168\Finance\Util\CustomerRepaymentAbstract\EqualPrincipalAbstract;
use MiaoChe168\Finance\Util\ResultTrait;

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
    }
}
