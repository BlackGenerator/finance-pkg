<?php
/**
 * 收费接口
 * User: test
 * Date: 17-11-28
 * Time: 上午11:33
 */

namespace Finance\FinanceInterface;

/**
 * Interface Charge
 * @package Finance\FinanceInterface
 */
interface Charge
{
    /**
     * 获取客户信息
     * @return mixed
     */
    public function getClientInfo();

    /**
     * 获取收费信息
     * @return mixed
     */
    public function getChargeInfo();

    /**
     * 获取收款信息
     * @return mixed
     */
    public function getCollectionInfo();

    /**获取收费结果
     * @return mixed
     */
    public function getChargeResult();


}
