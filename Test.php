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

$repayment = new \Finance\Util\Repayment\EqualPrincipal(new \Finance\Util\Date());
var_dump($repayment->getResult(5200, 0.5, 10, 0, '2011-02-02'));

//$repayment = new \Finance\Util\Repayment(new \Finance\Util\Date());
//var_dump($repayment->getEqualPrincipal(5200, 0.5, 5, '2011-02-02'));
