<?php
/**
 * Created by PhpStorm.
 * User: phper
 * Date: 2017/12/20
 * Time: 12:05
 */
namespace Finance\FinanceAbstract;

use Finance\FinanceInterface\RepaymentExecptionHandle as RepaymentExecptionHandleInterface;
use Finance\FinanceTableMappings\TableRepaymentAccount;

class RepaymentExecptionHandle implements RepaymentExecptionHandleInterface
{
    public $orderModel;
    public $accountModel;

    use TableRepaymentAccount;
    /**
     * 给距离下次还款时间还有15天的客户发送短信通知下次还款时间
     * @param array $param
     * @return
     */
    public function seedSMSRemindDiff15($firstDate,$lastDate)
    {
        $result = $this->accountModel->where('is_settle','1')
            ->whereBetween("$this->account_next_time",[date('Y-m-d',strtotime($firstDate) + time()),date('Y-m-d',strtotime($lastDate) + time())])
            ->get();
        dd($result);
        $order_arr = array();
        foreach ($result as $res){
            if(strtotime($res[$this->account_next_time]) - strtotime($firstDate) > time() && strtotime($res[$this->account_next_time]) - strtotime($lastDate) >= time()){
                //发送短信
                $order_arr[] = $res[$this->account_order_id];
            }
        }
        return $order_arr;
        $client_res[] = array();
        foreach($order_arr as $order_id){
            $client_res[] = $this->orderModel->select('clients.*')->where("$this->order_field_id",$order_id)
                                            ->innerJoin('clients','orders.'."$this->order_field_client_id",'clients.'."$this->client_id")
                                            ->first();
        }
        return $client_res;
        // TODO: Implement seedSMSRemindDiff15() method.
    }

    /**
     * 给当前已逾期客户发送短信通知
     * @param array $param
     * @return
     */
    public function seedSMSRemindOverdue(array $param)
    {
        $result = $this->accountModel->where('is_settle', '1')->get();
        $order_arr = array();
        foreach ($result as $res) {
            if (strtotime($res[$this->account_next_time]) > time()) {
                $order_arr[] = $res[$this->account_order_id];
            }
            // TODO: Implement seedSMSRemindOverdue() method.
        }
        return $order_arr;
        $client_res[] = array();
        foreach($order_arr as $order_id){
            $client_res[] = $this->orderModel->select('clients.*')->where("$this->order_field_id",$order_id)
                ->innerJoin('clients','orders.'."$this->order_field_client_id",'clients.'."$this->client_id")
                ->first();
        }
        return $client_res;
    }
}