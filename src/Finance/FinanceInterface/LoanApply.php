<?php
/**
 * 贷款申请
 * User: test
 * Date: 17-11-28
 * Time: 下午3:47
 */

namespace Finance\FinanceInterface;

/**
 * Interface LoanApply
 * @package Finance\FinanceInterface
 */
interface LoanApply
{
    /**
     * 获取客户信息
     * @return mixed
     */
    public function getClientInfo();

    /**
     * 获取客户方贷款方案
     * @return mixed
     */
    public function getClientLoanPlan();

    /**
     * 获取服务方贷款方案
     * @return mixed
     */
    public function getServerLoanPlan();

    /**推送贷款申请
     * @return mixed
     */
    public function pushLoanApply();

    /**
     * 获取贷款结果
     * @return mixed
     */
    public function getLoanResult();
}
