<?php
/**
 * 基本信息接口
 * User: Administrator
 * Date: 2017/11/27
 * Time: 10:30
 */
namespace Finance\FinanceAbstract;

abstract class CustomerInformation
{
    /**
     * @return mixed
     * 上传基本身份信息
     */
    public function basisDocuments()
    {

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

}