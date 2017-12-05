<?php
/**
 * Created by PhpStorm.
 * User: test
 * Date: 17-12-5
 * Time: 下午5:30
 */

namespace FinanceInterfaceModel;

interface Plan
{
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
    public function update(array $input) :bool ;

    /**
     * @param array $input
     * @return bool
     */
    public function destroy(array $input) : bool;

}
