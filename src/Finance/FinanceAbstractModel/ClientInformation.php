<?php
/**
 * 基本信息接口
 * User: Administrator
 * Date: 2017/11/27
 * Time: 10:30
 */
namespace Finance\FinanceAbstractModel;

abstract class ClientInformation
{
    protected $clientModel;    //客户身份信息模型
    protected $carModel;         //客户车辆信息模型
    protected $orderModel;       //客户贷款信息模型

    /**
     * ClientInformation constructor.
     * @param Client $client
     * @param Car $car
     * @param Order $order
     */
    public function __construct(Client $client, Car $car, Order $order)
    {
        $this->clientModel = $client;
        $this->carModel = $car;
        $this->orderModel = $order;
    }

    /**
     * 获取客户方所需的贷款方案
     * @param int $key
     * @return mixed
     */
    public function getClientLoanPlan(int $key)
    {
        return $this->orderModel->show($key);
    }
}
