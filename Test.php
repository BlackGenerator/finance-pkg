<?php

//require "vendor/autoload.php";

//use Finance\Customer\CustomerClient;
//
//$model = new CustomerClient();
//var_dump(json_encode($model->index()));
//var_dump("test");
//$dateArray = getdate(strtotime('2011-02-31'));
//$dateArray = explode('-','2011-02-31');
//var_dump(checkdate($dateArray[1],$dateArray[2],$dateArray[0]));
//
//
//$date = new DateTime('2011-02-31');
//$interval = new DateInterval('P0M');
//
//$date->add($interval);
//echo $date->format('Y-m-d') . "\n";
//
//$date->add($interval);
//echo $date->format('Y-m-d') . "\n";

require "vendor/autoload.php";

$repayment = new \MiaoChe168\Finance\CustomerRepayment\NormalRepayment();
try {
    var_dump($repayment->getResult(
        'equalLimit',
        5200,
        0.5,
        1,
        4,
        '2011-02-02',
        [1,10,10,124,141]
    ));
} catch (\MiaoChe168\Finance\Exceptions\InvalidParameterException $e) {
    return $e->getPrevious();
} catch (\MiaoChe168\Finance\Exceptions\InvalidPrincipalException $e) {
    return $e->getPrevious();
}

//$repayment = new \Finance\Util\Repayment(new \Finance\Util\Date());
//var_dump($repayment->getEqualPrincipal(5200, 0.5, 5, '2011-02-02'));
