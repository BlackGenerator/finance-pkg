<?php
/**
 * 基本信息接口
 * User: Administrator
 * Date: 2017/11/27
 * Time: 10:30
 */
namespace Finance\FinanceAbstractModel;

/**
 * @property Client clientModel
 */
abstract class ClientInformation
{
    protected $clientModel;    //客户身份信息模型
    protected $carModel;         //客户车辆信息模型
    protected $orderModel;       //客户贷款信息模型
    protected $financingModel;   //客户订单融资信息模型

    /**
     * 上传基本身份信息
     * @return mixed
     */
    public function basisDocuments()
    {
        $result = $this->clientModel->store();
        return $result;
    }

    /**
     * @return mixed
     * 上传基本车辆信息
     */
    public function basisCar()
    {

    }

    /**
     * @return mixed
     * 上传基本贷款信息
     */
    public function basisLoan()
    {

    }

    /**

     * @return mixed
     * 上传基本融资信息
     */
    public function basisFinancing()
    {

    }

    /**
     * @return mixed
     * 修改客户基本身份信息
     */
    public function modifyBasisDocuments()
    {
        $result = $this->clientModel->modify();
        return $result;
    }

    /**
     * @return mixed
     * 修改车辆信息
     */
    public function modifyBasisCar()
    {

    }

    /**
     * @return mixed
     * 修改基本贷款信息
     */
    public function modifyBasisLoan()
    {

    }

    /**
     * @return mixed
     * 修改基本融资信息
     */
    public function modifyBasisFinancing()
    {

    }

    /**
     * @return mixed
     */
    public function getCustomerModel()
    {
        return $this->clientModel;
    }

    /**
     * @param Client $client
     * @return Client|object
     */
    public function setClientModel(Client $client)
    {
        /** @var object $client */
        return $this->clientModel = $client;
    }

    /**
     * @return mixed
     */
    public function getCarModel()
    {
        return $this->carModel;
    }

    /**
     * @param mixed $carModel
     */
    public function setCarModel($carModel)
    {
        $this->carModel = $carModel;
    }

    /**
     * @return mixed
     */
    public function getOrderModel()
    {
        return $this->orderModel;
    }

    /**
     * @param mixed $orderModel
     */
    public function setOrderModel($orderModel)
    {
        $this->orderModel = $orderModel;
    }

    /**
     * @return mixed
     */
    public function getFinancingModel()
    {
        return $this->financingModel;
    }

    /**
     * @param mixed $financingModel
     */
    public function setFinancingModel($financingModel)
    {
        $this->financingModel = $financingModel;
    }

}