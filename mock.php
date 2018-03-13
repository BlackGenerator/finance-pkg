<?php
/**
 * 测试计算公式 仅 CLI 模式可用
 * Created by PhpStorm.
 * User: dennyellen
 * Date: 2017/11/21
 * Time: 17:24
 */
require "vendor/autoload.php";
use Finance\Util\Financing;
use Finance\Util\Repayment;
use Finance\Util\Date;

/**
 * 检查是否为空
 * @param int $argc
 * @return bool|string
 * @internal param array $argv
 */
function checkRequire(int $argc)
{
    return $argc <= 1 ? 'Please check the parameters require!' : true;
}

/**
 * 检查参数类型 为数字
 * @param array $argv
 * @return bool|string
 */
function checkNum(array $argv)
{
    // 移除不需要的单元
    $result = array_shift($argv);
    $result = array_shift($argv);
    // 检查
    if (is_null($result)) {
        return 'Please check array !';
    } else {
        foreach ($argv as $value) {
            return is_numeric($value) ? true : 'Please check the parameter type !';
        }
    }
}

/**
 * 检查参数
 * @return bool|string
 */
function check()
{
    return !checkRequire($_SERVER['argc']) && checkNum($_SERVER['argv']) ? 'Please check the parameters !' : true;
}

/**
 * @return string
 */
function test()
{
    if (check() !== true) {
        return check();
    } else {
        // 批量赋值
        list ($file, $plan, $money, $interest, $nper) = $_SERVER['argv'];
        $repayment = new Repayment(new Date());
        $finance = new Financing(new Date());
        return $repayment->getEqualPrincipal(5200,0.5, 10, '2011-02-02');
//        // 判定方案是否有效
//        if (in_array($plan, get_class_methods($repayment), true)) {
//            return $repayment->$plan($money, $interest, $nper, '2011-02-02');
//        } elseif (in_array($plan, get_class_methods($finance), true)) {
//            return $finance->$plan($money, $interest, $nper);
//        } else {
//            return "File :$file Please check the plan !";
//        }
    }
}
var_dump(test());
