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
     * @return mixed
     * 对比上传方案是否正确
     */
    public function equalPlan();
    /**
     * @return mixed
     * 新增一条贷款记录
     */
    public function insertOrder();

}