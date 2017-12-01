<?php
/**
 * 客户借款申请
 * User: Administrator
 * Date: 2017/11/29
 * Time: 10:23
 */

namespace Finance\FinanceAbstract;

//use Finance\FinanceAbstractModel\Base;
use Finance\FinanceInterface\LoanApply;

abstract class ClientLoanApply implements LoanApply
{

    public $clientModel;     //客户信息表
    public $plan;            //贷款方方案表
    public $clientStatus;    //客户状态表
    public $clientRepayment; //客户贷款信息表

    /**
     * 获取客户信息
     * @param array $input
     * @return mixed
     */
    public function getClientInfo(array $input)
    {
        // TODO: Implement getClientInfo() method.
        //默认按照id查询
        if ($input && $this->clientModel) {
            return $this->clientModel->where('id', $input['id'])->get();
        }
        return null;
    }

    /**
     * 获取客户方贷款方案
     * @param array $input
     * @return mixed
     */
    public function getClientLoanPlan(array $input)
    {
        //获取客户贷款方案并对比,如果没问题然后新增
        // TODO: Implement getClientLoanPlan() method.
        if ($input) {
            if ($this->equalPlan($input)) {
                if ($insert_data =  $this->insertOrder($input)) {
                    return $this->getLoanResult($insert_data);
                }
                return null;
            }
            return null;
        }
        return null;
    }

    /**
     * 获取服务方贷款方案
     * @param array $input
     * @return mixed
     */
    public function getServerLoanPlan(array $input)
    {
        //按照贷款场景和条件查询可用方案
        //贷款金额与车辆估价成正比
        // TODO: Implement getServerLoanPlan() method.
        if ($this->plan) {
            if ($input['is_continue'] == 1) {
                return $this->plan->where('is_continue', 1)->where('status', 1)->get();
            } else {
                return $this->plan->where('is_continue', 0)->where('status', 1)->get();
            }
        }
        return null;
    }

    /**推送贷款申请
     * @param array $input
     * @return mixed
     */
    public function pushLoanApply(array $input)
    {
        // TODO: Implement pushLoanApply() method.
        if ($this->clientStatus && $input['id']) {
            return $this->clientStatus->where('id', $input['id'])->update('status', 1);
        }
        return null;
    }

    /**
     * 获取贷款结果
     * @param array $input
     * @return mixed
     */
    public function getLoanResult(array $input)
    {
        // TODO: Implement getLoanResult() method.
        if ($input) {
            return $input;
        }
        return null;
    }
    /**
     * @param array $input
     * @return mixed
     * 对比上传方案是否正确
     */
    public function equalPlan(array $input)
    {
        // TODO: Implement equalPlan() method.
        if ($input && $this->plan) {
            $result = $this->plan->findOrFail($input['plan_id']);
            if ($result == $input) {
                return true;
            }
            return false;
        }
        return null;
    }

    /**
     * @param array $input
     * @return mixed
     * 新增一条贷款记录
     */
    public function insertOrder(array $input)
    {
        // TODO: Implement insertOrder() method.
        if ($input && $this->clientRepayment) {
            $result = $this->clientRepayment->firstOrCreate($input);
            if ($result) {
                return $result;
            }
            return false;
        }
        return null;
    }

}