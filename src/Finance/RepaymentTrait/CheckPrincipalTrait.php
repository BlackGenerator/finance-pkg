<?php
declare(strict_types=1);
namespace MiaoChe168\Finance\RepaymentTrait;

use MiaoChe168\Finance\Exceptions\InvalidPrincipalException;

trait CheckPrincipalTrait
{
    /**
     * @param array $principal
     * @param int $nper
     * @return bool
     * @throws InvalidPrincipalException
     */
    public function checkNperPrincipal(array $principal, int $nper):bool
    {
        if (count($principal) !== $nper) {
            throw  new InvalidPrincipalException('Invalid Principal for Nper !');
        } else {
            return true;
        }
    }

    /**
     * @param array $principal
     * @param int $money
     * @return bool
     * @throws InvalidPrincipalException
     */
    public function checkPrincipalMoney(array $principal, int $money):bool
    {
        if (array_sum($principal) !== $money) {
            throw  new InvalidPrincipalException('Invalid Principal for Money !');
        } else {
            return true;
        }
    }
}
