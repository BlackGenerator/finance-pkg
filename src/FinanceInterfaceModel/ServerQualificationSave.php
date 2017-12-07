<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/12/4
 * Time: 10:34
 */
namespace Finance\FinanceInterfaceModel;

interface ServerQuaficationSave
{
    /**
     * @param array $input
     * @return bool
     */
    public function saveQuafication(array $input) : bool;
}