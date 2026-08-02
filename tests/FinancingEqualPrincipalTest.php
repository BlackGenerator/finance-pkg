<?php

declare(strict_types=1);

namespace MiaoChe168\Finance\Tests;

/**
 * 融资等本等息 还款方案测试
 * 规则：等本等息，利息基于每期剩余本金计算（逐期递减）
 */
class FinancingEqualPrincipalTest extends RepaymentTestCase
{
    protected string $plan = 'financingEqualPrincipal';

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
        $this->assertEquals(1300, $result['shouldMoney']);
    }

    public function testInterestDecreasesOverTime(): void
    {
        $input = $this->getValidInput();

        $interests = [];
        for ($i = 1; $i <= $input['nper']; $i++) {
            $input['currentNper'] = $i;
            $result    = $this->callGetResult($input);
            $interests[] = $result['shouldInterest'];
        }

        $this->assertLessThanOrEqual($interests[0], $interests[1], '', 0.01);
        $this->assertEquals(0, $interests[3], '', 0.01);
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

    public function testRentalDecreasesOverTime(): void
    {
        $input = $this->getValidInput();

        $rentals = [];
        for ($i = 1; $i < $input['nper']; $i++) {
            $input['currentNper'] = $i;
            $result  = $this->callGetResult($input);
            $rentals[] = $result['rental'];
        }

        for ($i = 0; $i < count($rentals) - 1; $i++) {
            $this->assertGreaterThanOrEqual($rentals[$i + 1], $rentals[$i], '', 0.01);
        }
    }

    public function testLastNperRentalIsPrincipalOnly(): void
    {
        $result = $this->callGetResult($this->input(['currentNper' => 4]));
        $this->assertEquals(0, $result['shouldInterest'], '', 0.01);
        $this->assertEquals(1300, $result['rental'], '', 0.01);
    }

    public function testZeroNperRentalIsInterestOnly(): void
    {
        // currentNper === 0 分支：应还总额 = 仅利息
        $result = $this->callGetResult($this->input(['currentNper' => 0]));
        $this->assertEquals(26.00, $result['rental'], '', 0.01);
    }
}
