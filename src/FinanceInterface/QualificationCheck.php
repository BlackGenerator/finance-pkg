<?php
/**
 * 资质检查接口
 * User: Administrator
 * Date: 2017/11/23
 * Time: 10:32
 */
namespace Finance\FinanceInterface;

/**
 * Interface QualificationCheck
 * @package Finance\FinanceInterface
 */
interface QualificationCheck
{

    /**
     * 获取客户方方资质要求
     * @param int $key
     * @return mixed
     */
    public function clientQualificationRequire(int $key);

    /**
     * 获取服务方资质要求
     * @param int $key
     * @return mixed
     */
    public function serverQualificationRequire(int $key);

    /**
     * 检查资质
     * @param int $client_key
     * @param int $server_key
     * @return mixed
     */
    public function checkQualification(int $client_key,int $server_key);

    /**
     * 获取检查结果
     * @param int $key
     * @return mixed
     */
    public function checkResult(int $key);



//    /**
//     * id索引查询
//     * @param $key
//     * @return
//     */
//    public function getClientProgressById(int $key);
//
//    /**
//     * 查询证件是否齐全
//     * @param array $param
//     * @param int $key
//     * @return
//     */
//    public function checkDocumentsComplete(array $param, int $key);
//
//    /**
//     * 查询风控是否通过
//     * @param array $param
//     * @param int $key
//     * @return
//     */
//    public function checkRiskPassed(array $param, int $key);
//
//    /**
//     * 查询手续是否办完
//     * @param array $param
//     * @param int $key
//     * @return
//     */
//    public function checkProceduresComplete(array $param, int $key);
//
//    /**
//     * 是否确定同意放款
//     * @param array $param
//     * @param int $key
//     * @return
//     */
//    public function checkConfirmLoan(array $param, int $key);
}
