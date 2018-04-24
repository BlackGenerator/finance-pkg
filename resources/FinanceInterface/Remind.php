<?php
/**
 * 提醒接口
 * User: Administrator
 * Date: 2017/11/23
 * Time: 10:34
 */
namespace Finance\FinanceInterface;

/**
 * Interface Remind
 * @package Finance\FinanceInterface
 */
interface Remind
{
    /**
     * id索引查询
     * @param int $key
     * @return
     */
    public function getInfoById(int $key);

    /**
     * 传入条件获取所需客户信息
     * @param array $condition
     * @return mixed
     */
    public function getClientInfo(array $condition);

    /**
     * 设置提醒内容
     * @return mixed
     */
    public function setRemind();

    /**
     * 推送提醒
     * @return mixed
     */
    public function pushRemind();


}
