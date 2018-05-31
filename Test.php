<?php
declare(strict_types=1);
error_reporting(E_ALL^E_NOTICE);
require "vendor/autoload.php";

use MiaoChe168\Finance\CustomerRepayment\NormalRepayment;
use MiaoChe168\Finance\Exceptions\InvalidParameterException;
use MiaoChe168\Finance\Exceptions\InvalidPrincipalException;
use MiaoChe168\Finance\Exceptions\InvalidDateException;

$repayment = new NormalRepayment();

try {
    print_r($repayment->getResult(
        'equalLimit',
        5200,
        0.5,
        4,
        4,
        '2011',
        [1300, 1300, 1300, 1300]
    ));
} catch (InvalidParameterException $exception) {
    echo $exception;
} catch (InvalidPrincipalException $exception) {
    echo $exception;
} catch (InvalidDateException $exception) {
    echo $exception;
}
