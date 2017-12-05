<?php
/**
 * 基础模型接口
 * User: su
 * Date: 17-12-5
 * Time: 下午11:59
 */

namespace Finance\FinanceInterfaceModel;


interface Base
{
    /**
     * @return mixed
     */
    public function getKey();

    /**
     * @return mixed
     */
    public function show();

    /**
     * @return mixed
     */
    public function index();

    /**
     * @param array $input
     * @return mixed
     */
    public function store(array $input) : bool ;

    /**
     * @param array $input
     * @return mixed
     */
    public function update(array $input) : bool ;

    /**
     * @param array $input
     * @return bool
     */
    public function destroy(array $input) : bool;

}