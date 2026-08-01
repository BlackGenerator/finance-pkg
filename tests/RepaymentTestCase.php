<?php

declare(strict_types=1);

namespace MiaoChe168\Finance\Tests;

use MiaoChe168\Finance\Exceptions\InvalidDateException;
use MiaoChe168\Finance\Exceptions\InvalidParameterException;
use MiaoChe168\Finance\Exceptions\InvalidPrincipalException;
use MiaoChe168\Finance\CustomerRepayment\NormalRepayment;
use PHPUnit\Framework\TestCase;

/**
 * 还款方案公共测试基类。
 * 继承 PHPUnit\Framework\TestCase，子测试类可正常使用 expectException()、assertEquals() 等原生方法。
 *
 * 测试数据由子测试类通过 getValidInput() 提供。
 */
abstract class RepaymentTestCase extends TestCase
{
    protected NormalRepayment $repayment;
    protected string $plan;

    public function setUp(): void
    {
        parent::setUp();
        $this->repayment = new NormalRepayment();
    }

    /**
     * 返回一份合法的测试输入参数。
     *
     * @return array{plan: string, money: int, interestRate: float, nper: int, currentNper: int, date: string, principal?: array}
     */
    abstract protected function getValidInput(): array;

    /**
     * 通用测试：返回结构完整。
     */
    public function testGetResultReturnsArray(): void
    {
        $input  = $this->getValidInput();
        $result = $this->callGetResult($input);

        $this->assertIsArray($result);
        $keys = [
            'shouldInterest', 'shouldMoney', 'surplusInterest',
            'surplusPrincipal', 'rental', 'currentRepaymentDate', 'nextRepaymentDate',
        ];
        foreach ($keys as $key) {
            $this->assertArrayHasKey($key, $result);
        }
    }

    /**
     * 通用测试：数值字段均为数值。
     */
    public function testGetResultWithValidNperAndDate(): void
    {
        $input  = $this->getValidInput();
        $result = $this->callGetResult($input);

        $this->assertIsNumeric($result['shouldInterest']);
        $this->assertIsNumeric($result['shouldMoney']);
        $this->assertIsFloat($result['surplusInterest']);
        $this->assertIsNumeric($result['surplusPrincipal']);
        $this->assertIsNumeric($result['rental']);
    }

    /* ------------------------------------------------------------------ */
    /* 异常测试（通用）                                                      */
    /* ------------------------------------------------------------------ */

    public function testThrowsOnInvalidNperZero(): void
    {
        $this->expectException(InvalidParameterException::class);

        $input = $this->getValidInput();
        $input['nper'] = 0;
        $this->callGetResult($input);
    }

    public function testThrowsOnInvalidNperNegative(): void
    {
        $this->expectException(InvalidParameterException::class);

        $input = $this->getValidInput();
        $input['nper'] = -1;
        $this->callGetResult($input);
    }

    public function testThrowsOnCurrentNperGreaterThanNper(): void
    {
        $this->expectException(InvalidParameterException::class);

        $input = $this->getValidInput();
        $input['currentNper'] = $input['nper'] + 1;
        $this->callGetResult($input);
    }

    public function testThrowsOnCurrentNperNegative(): void
    {
        $this->expectException(InvalidParameterException::class);

        $input = $this->getValidInput();
        $input['currentNper'] = -1;
        $this->callGetResult($input);
    }

    public function testThrowsOnInvalidDate(): void
    {
        $this->expectException(InvalidDateException::class);

        $input = $this->getValidInput();
        $input['date'] = 'not-a-date';
        $this->callGetResult($input);
    }

    public function testThrowsOnInvalidDateMonth(): void
    {
        $this->expectException(InvalidDateException::class);

        $input = $this->getValidInput();
        $input['date'] = '2021-13-01';
        $this->callGetResult($input);
    }

    public function testThrowsOnInvalidPlan(): void
    {
        $this->expectException(InvalidParameterException::class);

        $input = $this->getValidInput();
        $input['plan'] = 'nonexistent';
        $this->callGetResult($input);
    }

    /* ------------------------------------------------------------------ */
    /* 工具方法                                                             */
    /* ------------------------------------------------------------------ */

    /**
     * 构造参数数组，允许调用方覆盖特定字段。
     */
    protected function input(array $overrides = []): array
    {
        $base = $this->getValidInput();
        return array_merge($base, $overrides);
    }

    protected function callGetResult(array $input): array
    {
        return $this->repayment->getResult(
            plan:         $input['plan'],
            money:        $input['money'],
            interestRate: $input['interestRate'],
            nper:         $input['nper'],
            currentNper:  $input['currentNper'],
            date:         $input['date'],
            principal:    $input['principal'] ?? null,
        );
    }
}
