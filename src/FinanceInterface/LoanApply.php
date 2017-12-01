<?php
/**
 * 贷款申请
 * User: test
 * Date: 17-11-28
 * Time: 下午3:47
 */

namespace Finance\FinanceInterface;

interface LoanApply
{
    /**
     * 获取客户信息
     * @param array $input
     * @return mixed
     */
    public function getClientInfo(array $input);

    /**
     * 获取客户方贷款方案
     * @param array $input
     * @return mixed
     */
    public function getClientLoanPlan(array $input);

    /**
     * 获取服务方贷款方案
     * @param array $input
     * @return mixed
     */
    public function getServerLoanPlan(array $input);

    /**推送贷款申请
     * @param array $input
     * @return mixed
     */
    public function pushLoanApply(array $input);

    /**
     * 获取贷款结果
     * @param array $input
     * @return mixed
     */
    public function getLoanResult(array $input);

    /**
     * @param array $input
     * @return mixed
     * 对比上传方案是否正确
     */
    public function equalPlan(array $input);
    /**
     * @param array $input
     * @return mixed
     * 新增一条贷款记录
     */
    public function insertOrder(array $input);

}