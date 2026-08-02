<?php

declare(strict_types=1);

namespace MiaoChe168\Finance\Tests;

/**
 * 等本等息 还款方案测试
 * 规则：每月偿还固定本金 + 固定利息（按月利率 × 本金计算），最后一期不还利息
 */
class EqualPrincipalTest extends RepaymentTestCase
{
    protected string $plan = 'equalPrincipal';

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

    public function testFirstNperPrincipal(): void
    {
        $result = $this->callGetResult($this->input());
        // 第一期本金 = 5200 - floor(5200/4)*3 = 1300
        $this->assertEquals(1300, $result['shouldMoney']);
    }

    public function testNonFirstNperPrincipal(): void
    {
        $result = $this->callGetResult($this->input(['currentNper' => 2]));
        // 非第一期本金 = floor(5200 - 5200/4 * 3) = 1300
        $this->assertEquals(1300, $result['shouldMoney']);
    }

    public function testInterestFixedPerNper(): void
    {
        $result = $this->callGetResult($this->input());
        $this->assertEquals(26.00, $result['shouldInterest'], '', 0.01);
    }

    public function testLastNperNoInterest(): void
    {
        $result = $this->callGetResult($this->input(['currentNper' => 4]));
        $this->assertEquals(0, $result['shouldInterest'], '', 0.01);
    }

    public function testTotalPrincipalSumsToMoney(): void
    {
        $input = $this->getValidInput();
        $sum   = 0;

        for ($i = 1; $i <= $input['nper']; $i++) {
            $input['currentNper'] = $i;
            $result = $this->callGetResult($input);
            $sum += $result['shouldMoney'];
        }

        $this->assertEquals($input['money'], $sum);
    }

    public function testRentalIsInterestPlusPrincipal(): void
    {
        $result = $this->callGetResult($this->input());
        // 第1期：26.00 + 1300 = 1326.00
        $this->assertEquals(1326.00, $result['rental'], '', 0.01);
    }

    public function testLastNperRentalIsPrincipalOnly(): void
    {
        $result = $this->callGetResult($this->input(['currentNper' => 4]));
        $this->assertEquals(1300, $result['rental'], '', 0.01);
    }

    public function testZeroNperRentalIsInterestOnly(): void
    {
        // currentNper === 0 分支：应还总额 = 仅利息
        $result = $this->callGetResult($this->input(['currentNper' => 0]));
        $this->assertEquals(26.00, $result['rental'], '', 0.01);
    }
}
