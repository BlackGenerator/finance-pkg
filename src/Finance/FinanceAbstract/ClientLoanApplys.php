<?php
/**
 * 客户借款申请
 * User: Administrator
 * Date: 2017/11/29
 * Time: 10:23
 */

namespace Finance\FinanceAbstract;

use Finance\FinanceInterface\LoanApply;
use Illuminate\Http\Request;

abstract class ClientLoanApply implements LoanApply
{

    protected $clientModel;     //客户信息表
    protected $plan;            //贷款方方案表
    protected $clientStatus;    //客户状态表
    protected $clientRepayment; //客户贷款信息表

    /**
     * 获取客户信息
     * @param Request $request
     * @return mixed
     */
    public function getClientInfo(Request $request)
    {
        // TODO: Implement getClientInfo() method.
        //默认按照id查询
        $data = $request->all();
        if ($data && $this->clientModel) {
            return $this->clientModel->where('id', $data['id'])->get();
        }
        return null;
    }

    /**
     * 获取客户方贷款方案
     * @param Request $request
     * @return mixed
     */
    public function getClientLoanPlan(Request $request)
    {
        //获取客户贷款方案并对比,如果没问题然后新增
        // TODO: Implement getClientLoanPlan() method.
        $data = $request->all();
        if ($data) {
            if ($this->equalPlan($data)) {
                if ($insert_data =  $this->insertOrder($data)) {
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
     * @param Request $request
     * @return mixed
     */
    public function getServerLoanPlan(Request $request)
    {
        //按照贷款场景和条件查询可用方案
        //贷款金额与车辆估价成正比
        // TODO: Implement getServerLoanPlan() method.
        if ($this->plan) {
            if ($request->is_continue == 1) {
                return $this->plan->where('is_continue', 1)->where('status', 1)->get();
            } else {
                return $this->plan->where('is_continue', 0)->where('status', 1)->get();
            }
        }
        return null;
    }

    /**推送贷款申请
     * @param array $param
     * @return mixed
     */
    public function pushLoanApply(array $param)
    {
        // TODO: Implement pushLoanApply() method.
        if ($this->clientStatus && $param['id']) {
            return $this->clientStatus->where('id', $param['id'])->update('plan_sta', 1);
        }
        return null;
    }

    /**
     * 获取贷款结果
     * @param object $insert
     * @return mixed
     */
    public function getLoanResult(object $insert)
    {
        // TODO: Implement getLoanResult() method.
        if ($insert) {
            return $insert;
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
    /**
     * @param object $model
     * @return mixed
     * 设置客户信息表
     */
    public function setClientModel(object $model) : void
    {
        $this->clientModel = $model;
    }
    /**
     * @return mixed
     * 获取客户信息表
     */
    public function getClientModel()
    {
        return $this->clientModel;
    }
    /**
     * @param object $model
     * @return mixed
     * 设置贷款方方案表
     */
    public function setPlanModel(object $model) : void
    {
        $this->plan = $model;
    }
    /**
     * @return mixed
     * 获取贷款方方案表
     */
    public function getPlanModel()
    {
        return $this->plan;
    }
    /**
     * @param object $model
     * @return mixed
     * 设置客户状态表
     */
    public function setClientStatusModel(object $model) : void
    {
        $this->clientStatus = $model;
    }
    /**
     * @return mixed
     * 获取客户状态表
     */
    public function getClientStatusModel()
    {
        return $this->clientStatus;
    }
    /**
     * @param object $model
     * @return mixed
     * 设置客户贷款信息表
     */
    public function setClientRepaymentModel(object $model) : void
    {
        $this->clientRepayment = $model;
    }
    /**
     * @return mixed
     * 获取客户贷款信息表
     */
    public function getClientRepaymentModel()
    {
        return $this->clientRepayment;
    }


}