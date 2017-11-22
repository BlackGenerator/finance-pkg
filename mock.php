<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/11/21
 * Time: 17:24
 */
use Financing;
use Repayment;

/**
 * 检查是否为空
 * @param array $argv
 * @return bool|string
 */
function checkRequire(array $argv)
{
    $num = count($argv);
    return $num <= 1 ? 'Please check the parameters !' : true;
}

/**
 * 检查参数类型 为数字
 * @param array $argv
 * @return bool|string
 */
function checkNum(array $argv)
{
    foreach ($argv as $key => $value) {
        return !ctype_digit($value) ? 'Please check the parameter type !' : true;
    }
}

/**
 * 检查参数
 * @param array $argv
 * @return bool|string
 */
function check(array $argv){
    return checkRequire($argv) && checkNum($argv) ? 'Please check the parameters !' : true;
}

/**
 * @param array $argv
 * @return string
 */
function test(array $argv)
{
    list ($file ,$plan ,$money ,$interest ,$nper) = $argv;
    $repayment = new \Repayment;
    $finance = new \Financing;
    if (in_array($plan ,get_class_methods($repayment),true)){
        return $repayment->$plan($money,$interest,$nper);
    }elseif (in_array($plan ,get_class_methods($finance),true)){
        return $finance->$plan($money,$interest,$nper);
    }else{
        return 'Please check the plan !';
    }
}
var_dump(test($argv));
// list ($file ,$plan ,$money ,$interest ,$nper) = $argv;
// var_dump($file ?? $plan ?? $money ?? $interest ?? $nper);
/*     
    // 批量赋值
    list ($file ,$plan ,$money ,$interest ,$nper) = $argv;
    // 判定
    if($file ?? $plan ?? $money ?? $interest ?? $nper){
        return true;
    }else{
        return false;
    }
     */
// var_dump(checkRequire($argv));
// function checkNum($carry, $item)
// {
//     $carry = ctype_digit($item);
//     return $carry;
// }