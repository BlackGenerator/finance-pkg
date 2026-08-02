<?php

declare(strict_types=1);

namespace MiaoChe168\Finance\Tests\Console;

use MiaoChe168\Finance\Console\RepaymentCalculator;
use PHPUnit\Framework\TestCase;

/**
 * CLI 还款计算工具测试
 */
class RepaymentCalculatorTest extends TestCase
{
    private RepaymentCalculator $calculator;

    public function setUp(): void
    {
        parent::setUp();
        $this->calculator = new RepaymentCalculator();
    }

    public function testValidBeforeInterestArgsReturnsZero(): void
    {
        ob_start();
        $code = $this->calculator->run([
            '--plan', 'beforeInterest', '--money', '5200',
            '--rate', '0.5', '--nper', '4', '--date', '2021-01-15',
        ]);
        ob_end_clean();
        $this->assertEquals(0, $code);
    }

    public function testValidEqualPrincipalArgsReturnsZero(): void
    {
        ob_start();
        $code = $this->calculator->run([
            '--plan', 'equalPrincipal', '--money', '5200',
            '--rate', '0.5', '--nper', '4', '--date', '2021-01-15',
        ]);
        ob_end_clean();
        $this->assertEquals(0, $code);
    }

    public function testValidEqualLimitWithPrincipalReturnsZero(): void
    {
        ob_start();
        $code = $this->calculator->run([
            '--plan', 'equalLimit', '--money', '5200',
            '--rate', '0.5', '--nper', '4', '--date', '2021-01-15',
            '--principal', '1300,1300,1300,1300',
        ]);
        ob_end_clean();
        $this->assertEquals(0, $code);
    }

    public function testValidFinancingEqualPrincipalReturnsZero(): void
    {
        ob_start();
        $code = $this->calculator->run([
            '--plan', 'financingEqualPrincipal', '--money', '5200',
            '--rate', '0.5', '--nper', '4', '--date', '2021-01-15',
        ]);
        ob_end_clean();
        $this->assertEquals(0, $code);
    }

    public function testDefaultCurrentNper(): void
    {
        ob_start();
        $this->calculator->run([
            '--plan', 'beforeInterest', '--money', '5200',
            '--rate', '0.5', '--nper', '4', '--date', '2021-01-15',
        ]);
        $output = ob_get_clean();
        $this->assertStringContainsString('当前期数: 1', $output);
    }

    public function testCustomCurrentNper(): void
    {
        ob_start();
        $this->calculator->run([
            '--plan', 'beforeInterest', '--money', '5200',
            '--rate', '0.5', '--nper', '4', '--date', '2021-01-15',
            '--nper-current', '3',
        ]);
        $output = ob_get_clean();
        $this->assertStringContainsString('当前期数: 3', $output);
    }

    public function testInvalidDateReturnsOne(): void
    {
        ob_start();
        $code = $this->calculator->run([
            '--plan', 'beforeInterest', '--money', '5200',
            '--rate', '0.5', '--nper', '4', '--date', '2021-13-45',
        ]);
        ob_end_clean();
        $this->assertEquals(1, $code);
    }

    public function testInvalidNperReturnsOne(): void
    {
        ob_start();
        $code = $this->calculator->run([
            '--plan', 'beforeInterest', '--money', '5200',
            '--rate', '0.5', '--nper', '0', '--date', '2021-01-15',
        ]);
        ob_end_clean();
        $this->assertEquals(1, $code);
    }

    public function testHelpReturnsOne(): void
    {
        ob_start();
        $code = $this->calculator->run(['--help']);
        $output = ob_get_clean();
        $this->assertEquals(1, $code);
        $this->assertStringContainsString('用法:', $output);
    }

    public function testShortHelpReturnsOne(): void
    {
        ob_start();
        $code = $this->calculator->run(['-h']);
        $output = ob_get_clean();
        $this->assertEquals(1, $code);
        $this->assertStringContainsString('用法:', $output);
    }

    public function testOutputContainsPlanLabel(): void
    {
        ob_start();
        $code = $this->calculator->run([
            '--plan', 'beforeInterest', '--money', '5200',
            '--rate', '0.5', '--nper', '4', '--date', '2021-01-15',
        ]);
        $output = ob_get_clean();
        $this->assertEquals(0, $code);
        $this->assertStringContainsString('还款方案: 先息后本', $output);
        $this->assertStringContainsString('应还利息 (元)', $output);
        $this->assertStringContainsString('应还本金 (元)', $output);
        $this->assertStringContainsString('当期还款日', $output);
        $this->assertStringContainsString('下期还款日', $output);
    }

    public function testLastNperShowsNoNextDate(): void
    {
        ob_start();
        $code = $this->calculator->run([
            '--plan', 'beforeInterest', '--money', '5200',
            '--rate', '0.5', '--nper', '4', '--date', '2021-01-15',
            '--nper-current', '4',
        ]);
        $output = ob_get_clean();
        $this->assertEquals(0, $code);
        $this->assertStringContainsString('(最后一期，无下期)', $output);
    }

    public function testRentalValueMatchesCalculation(): void
    {
        ob_start();
        $this->calculator->run([
            '--plan', 'equalPrincipal', '--money', '5200',
            '--rate', '0.5', '--nper', '4', '--date', '2021-01-15',
        ]);
        $output = ob_get_clean();
        $this->assertStringContainsString('1,326.00', $output);
    }
}
