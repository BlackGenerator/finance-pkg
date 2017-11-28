<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/11/27
 * Time: 11:04
 * 基本信息类
 */
namespace Finance\FinanceAbstract;

use Finance\FinanceInterface\CustomerInformation;
use Illuminate\Http\Request;

// 此类应该包括客户信息表单上传、修改，基本信息文件管理等。
class CustomerInfo implements CustomerInformation
{

    protected $customerModel;    //客户身份信息模型
    protected $carModel;         //客户车辆信息模型
    protected $orderModel;       //客户贷款信息模型
    protected $financingModel;   //客户订单融资信息模型
    /**
     * @param Request $request
     * @return mixed
     * 上传基本身份信息
     */
    public function basisDocuments(Request $request)
    {
        // TODO: Implement basisDocuments() method.
        $data = $request->all();
        $result = $this->customerModel->firstOrCreate($data);
        return response('添加成功!', 200)
            ->header('Content-Type', 'text/plain');
    }

    /**
     * @param Request $request
     * @return mixed
     * 上传基本车辆信息
     */
    public function basisCar(Request $request)
    {
        // TODO: Implement basisCar() method.
        $data = $request->all();
        $result = $this->customerModel->firstOrCreate($data);
        return response('添加成功!', 200)
            ->header('Content-Type', 'text/plain');
    }

    /**
     * @param Request $request
     * @return mixed
     * 上传基本贷款信息
     */
    public function basisLoan(Request $request)
    {
        // TODO: Implement basisLoan() method.
        $data = $request->all();
        $result = $this->customerModel->firstOrCreate($data);
        return response('添加成功!', 200)
            ->header('Content-Type', 'text/plain');
    }

    /**
     * @param Request $request
     * @return mixed
     * 上传基本融资信息
     */
    public function basisFinancing(Request $request)
    {
        // TODO: Implement basisFinancing() method.
        $data = $request->all();
        $result = $this->customerModel->firstOrCreate($data);
        return response('添加成功!', 200)
            ->header('Content-Type', 'text/plain');
    }

    /**
     * @param Request $request
     * @return mixed
     * 修改客户基本身份信息
     */
    public function modifyBasisDocuments(Request $request)
    {
        // TODO: Implement modifyBasisDocuments() method.
        $data = $request->all();
        unset($data['cus_id']);
        $result = $this->customerModel->where('cus_id', $data['cus_id'])->update($data);
        return response('更新成功!', 200)
            ->header('Content-Type', 'text/plain');
    }

    /**
     * @param Request $request
     * @return mixed
     * 修改车辆信息
     */
    public function modifyBasisCar(Request $request)
    {
        // TODO: Implement modifyBasisCar() method.
        $data = $request->all();
        unset($data['car_id']);
        $result = $this->customerModel->where('car_id', $data['car_id'])->update($data);
        return response('更新成功!', 200)
            ->header('Content-Type', 'text/plain');
    }

    /**
     * @param Request $request
     * @return mixed
     * 修改基本贷款信息
     */
    public function modifyBasisLoan(Request $request)
    {
        // TODO: Implement modifyBasisLoan() method.
        $data = $request->all();
        unset($data['order_id']);
        $result = $this->customerModel->where('order_id', $data['order_id'])->update($data);
        return response('更新成功!', 200)
            ->header('Content-Type', 'text/plain');
    }

    /**
     * @param Request $request
     * @return mixed
     * 修改基本融资信息
     */
    public function modifyBasisFinancing(Request $request)
    {
        // TODO: Implement modifyBasisFinancing() method.
        $data = $request->all();
        unset($data['fin_id']);
        $result = $this->customerModel->where('fin_id', $data['fin_id'])->update($data);
        return response('更新成功!', 200)
            ->header('Content-Type', 'text/plain');
    }
    /**
     * @param object $model
     * @return mixed
     * 设置客户基本信息模型
     */
    public function setCustomerModel(object $model) : void
    {
        $this->customerModel = $model;
    }
    /**
     * @return mixed
     * 获取客户基本信息模型
     */
    public function getCustomerModel()
    {
        return $this->customerModel;
    }
    /**
     * @param object $model
     * @return mixed
     * 设置客户基本信息模型
     */
    public function setCarModel(object $model) : void
    {
        $this->carModel = $model;
    }
    /**
     * @return mixed
     * 获取客户基本信息模型
     */
    public function getCarModel()
    {
        return $this->carModel;
    }
    /**
     * @param object $model
     * @return mixed
     * 设置客户基本信息模型
     */
    public function setOrderModel(object $model) : void
    {
        $this->orderModel = $model;
    }
    /**
     * @return mixed
     * 获取客户基本信息模型
     */
    public function getOrderModel()
    {
        return $this->orderModel;
    }
    /**
     * @param object $model
     * @return mixed
     * 设置客户基本信息模型
     */
    public function setFinancingModel(object $model) : void
    {
        $this->financingModel = $model;
    }
    /**
     * @return mixed
     * 获取客户基本信息模型
     */
    public function getFinancingModel()
    {
        return $this->financingModel;
    }
}