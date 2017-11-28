<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/11/27
 * Time: 10:30
 * 基本信息接口
 */
namespace Finance\FinanceInterface;

use Illuminate\Http\Request;

interface CustomerInformation
{
    /**
     * @param Request $request
     * @return mixed
     * 上传基本身份信息
     */
    public function basisDocuments(Request $request);
    /**
     * @param Request $request
     * @return mixed
     * 上传基本车辆信息
     */
    public function basisCar(Request $request);
    /**
     * @param Request $request
     * @return mixed
     * 上传基本贷款信息
     */
    public function basisLoan(Request $request);
    /**
     * @param Request $request
     * @return mixed
     * 上传基本融资信息
     */
    public function basisFinancing(Request $request);
    /**
     * @param Request $request
     * @return mixed
     * 修改客户基本身份信息
     */
    public function modifyBasisDocuments(Request $request);
    /**
     * @param Request $request
     * @return mixed
     * 修改车辆信息
     */
    public function modifyBasisCar(Request $request);
    /**
     * @param Request $request
     * @return mixed
     * 修改基本贷款信息
     */
    public function modifyBasisLoan(Request $request);
    /**
     * @param Request $request
     * @return mixed
     * 修改基本融资信息
     */
    public function modifyBasisFinancing(Request $request);

}