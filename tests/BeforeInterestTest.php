<?php

declare(strict_types=1);

namespace MiaoChe168\Finance\Tests;

/**
 * 先息后本 还款方案测试
 * 规则：每月仅还利息，最后一期偿还全部本金
 */
class BeforeInterestTest extends RepaymentTestCase
{
    protected string $plan = 'beforeInterest';

    protected function getValidInput(): array
    {
        return [
            'plan'         => $this->plan,
            'money'        => 5200,
            'interestRate' => 0.5,
            'nper'         => 4,
            'currentNper'  => 1,
            'date'         => '2021-01-15',
        ];
    }

    public function testFirstNperInterest(): void
    {
        $result = $this->callGetResult($this->input());
        $this->assertEquals(26.00, $result['shouldInterest'], '', 0.01);
    }

    public function testFirstNperNoPrincipal(): void
    {
        $result = $this->callGetResult($this->input());
        $this->assertEquals(0, $result['shouldMoney']);
    }

    public function testLastNperRepayPrincipal(): void
    {
        $result = $this->callGetResult($this->input(['currentNper' => 4]));
        $this->assertEquals(0, $result['shouldInterest'], '', 0.01);
        $this->assertEquals(5200, $result['shouldMoney']);
    }

    public function testRentalFirstNperIsInterest(): void
    {
        $result = $this->callGetResult($this->input());
        $this->assertEquals(26.00, $result['rental'], '', 0.01);
    }

    public function testRentalLastNperIsPrincipal(): void
    {
        $result = $this->callGetResult($this->input(['currentNper' => 4]));
        $this->assertEquals(5200, $result['rental'], '', 0.01);
    }

    public function testRepaymentDateAdvances(): void
    {
        $result = $this->callGetResult($this->input(['date' => '2021-02-01']));
        // 当前还款日 = 2021-02-01 + 30天 = 2021-03-03
        $this->assertMatchesRegularExpression('/^2021-03-03$/', $result['currentRepaymentDate']);
    }

    public function testLastNperHasNoNextDate(): void
    {
        $result = $this->callGetResult($this->input(['currentNper' => 4]));
        $this->assertEmpty($result['nextRepaymentDate']);
    }
}
