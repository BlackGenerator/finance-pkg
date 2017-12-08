<?php
/**
 * Created by PhpStorm.
 * User: su
 * Date: 17-11-30
 * Time: 下午8:43
 */

require "vendor/autoload.php";

use Finance\Customer\CustomerClient;

$model = new CustomerClient();
var_dump(json_encode($model->index()));
var_dump("test");














