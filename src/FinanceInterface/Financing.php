<?php
/**
 * 融资接口
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/13
 * Time: 16:26
 */
namespace Finance\FinanceInterface;
/**
 * Interface Financing
 * @package Finance\FinanceInterface
 * 提交贷款请求->贷款成功->提交融资请求->提交融资成功状态，确认回款（融资失败生成融资失败状态）
 * ->生成一条融资记录，更新融资状态（生成一条首期收费记录？）
 */
interface Financing
{

    /**
     * 进件(提交融资申请)
     * @param array $input
     * @return mixed
     */
    public function intoPieces(array $input);

    /**
     * 回款（进件成功）
     * @param array $input
     * @return mixed
     */
    public function backMoney(array $input);


}