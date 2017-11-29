<?php
/**
 * 海创贷款申请类
 * User: Administrator
 * Date: 2017/11/29
 * Time: 15:42
 */



namespace Finance\Customer;

use Finance\FinanceAbstract\ClientLoanApply;
use Illuminate\Http\Request;

class HaiCustomerLoanApply extends ClientLoanApply
{
    public function __construct()
    {
        // 设置父类model
        $this->clientModel;
        $this->plan;
        $this->clientStatus;
        $this->clientRepayment;
    }
    /**
     * 获取方案
     * @param Request $request
     * @return mixed
     */
    public function getLoanPlan(Request $request)
    {
        $result = $this->getClientLoanPlan($request);
        return $result;
    }
    /**
     * 添加贷款记录
     * @param Request $request
     * @return mixed
     */
    public function insertCustomerOrder(Request $request)
    {
        $result = $this->getClientLoanPlan($request);
        return $result;
    }
}