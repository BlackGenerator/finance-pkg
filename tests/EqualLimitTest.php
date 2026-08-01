<?php

declare(strict_types=1);

namespace MiaoChe168\Finance\Tests;

use MiaoChe168\Finance\Exceptions\InvalidPrincipalException;
use TypeError;

/**
 * 等额本息 还款方案测试
 * 规则：每月还款总额相同，本金与利息比例逐期变化
 * 需要传入 principal 数组，长度等于 nper，总和等于 money
 */
class EqualLimitTest extends RepaymentTestCase
{
    protected string $plan = 'equalLimit';

    protected function getValidInput(): array
    {
        return [
            'plan'         => $this->plan,
            'money'        => 5200,
            'interestRate' => 0.5,
            'nper'         => 4,
            'currentNper'  => 1,
            'date'         => '2021-01-15',
            'principal'    => [1300, 1300, 1300, 1300],
        ];
    }

    public function testFirstNperUsesFirstPrincipal(): void
    {
        $result = $this->callGetResult($this->input());
        $this->assertEquals(1300, $result['shouldMoney']);
    }

    public function testLastNperNoInterest(): void
    {
        $result = $this->callGetResult($this->input(['currentNper' => 4]));
        $this->assertEquals(0, $result['shouldInterest'], '', 0.01);
    }

    public function testSecondNperInterestBasedOnRemainingPrincipal(): void
    {
        $result = $this->callGetResult($this->input(['currentNper' => 2]));
        // EqualLimitAbstract: $money 逐期减去 principal
        // 第2期剩余本金 = 5200 - 1300 - 1300 = 2600
        // 利息 = round(2600 * 0.5 / 100, 2) = 13.00
        $this->assertEquals(13.00, $result['shouldInterest'], '', 0.01);
    }

    public function testRentalsDecreaseBeforeLastNper(): void
    {
        $input = $this->getValidInput();

        $rentals = [];
        for ($i = 1; $i <= $input['nper']; $i++) {
            $input['currentNper'] = $i;
            $result  = $this->callGetResult($input);
            $rentals[] = $result['rental'];
        }

        // shouldMoney 固定(1300)，shouldInterest 逐期递减，所以 rental 逐期递减
        for ($i = 0; $i < $input['nper'] - 1; $i++) {
            $this->assertGreaterThanOrEqual($rentals[$i + 1], $rentals[$i], '', 0.01);
        }
    }

    /* ------------------------------------------------------------------ */
    /* EqualLimit 特有的 principal 校验                                     */
    /* ------------------------------------------------------------------ */

    public function testThrowsWhenPrincipalLengthMismatch(): void
    {
        $this->expectException(InvalidPrincipalException::class);

        $input = $this->input();
        $input['principal'] = [1300, 1300];
        $this->callGetResult($input);
    }

    public function testThrowsWhenPrincipalSumMismatch(): void
    {
        $this->expectException(InvalidPrincipalException::class);

        $input = $this->input();
        $input['principal'] = [1000, 1000, 1000, 1000]; // sum = 4000 ≠ 5200
        $this->callGetResult($input);
    }

    public function testThrowsWhenPrincipalNull(): void
    {
        $this->expectException(TypeError::class);

        $input = $this->input();
        unset($input['principal']);
        $this->callGetResult($input);
    }

    /**
     * EqualLimit 的特殊情况：先检查 principal（数组），再检查 nper，
     * 因此 nper 非法时先抛 InvalidPrincipalException（principal 长度与 nper 不匹配）。
     */
    public function testThrowsOnInvalidNperZero(): void
    {
        $this->expectException(InvalidPrincipalException::class);

        $input = $this->getValidInput();
        $input['nper'] = 0;
        $this->callGetResult($input);
    }

    public function testThrowsOnInvalidNperNegative(): void
    {
        $this->expectException(InvalidPrincipalException::class);

        $input = $this->getValidInput();
        $input['nper'] = -1;
        $this->callGetResult($input);
    }
}
