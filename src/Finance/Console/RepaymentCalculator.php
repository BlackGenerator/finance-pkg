<?php

declare(strict_types=1);

namespace MiaoChe168\Finance\Console;

use MiaoChe168\Finance\Exceptions\InvalidDateException;
use MiaoChe168\Finance\Exceptions\InvalidParameterException;
use MiaoChe168\Finance\Exceptions\InvalidPrincipalException;
use MiaoChe168\Finance\Exceptions\Exception as FinanceException;
use MiaoChe168\Finance\CustomerRepayment\NormalRepayment;

/**
 * CLI 还款计算工具
 *
 * 用法：
 *   php vendor/bin/repayment-calc --plan beforeInterest --money 5200 --rate 0.5 --nper 4 --date 2021-01-15
 *   php vendor/bin/repayment-calc --plan equalLimit --money 5200 --rate 0.5 --nper 4 --date 2021-01-15 --principal 1300,1300,1300,1300
 *
 * 可选参数 --nper-current (默认 1)：指定当前还款期数
 *
 * 支持方案：
 *   beforeInterest           先息后本
 *   equalPrincipal           等本等息
 *   equalLimit               等额本息（必须提供 --principal）
 *   financingEqualPrincipal  融资等本等息
 */
final class RepaymentCalculator
{
    private const SUPPORTED_PLANS = [
        'beforeInterest'          => '先息后本',
        'equalPrincipal'          => '等本等息',
        'equalLimit'              => '等额本息',
        'financingEqualPrincipal' => '融资等本等息',
    ];

    /**
     * 主入口：解析命令行参数并输出结果。
     *
     * @param array<int, string> $argv 命令行参数（不含脚本名）
     * @return int 退出码
     */
    public function run(array $argv): int
    {
        $opts = $this->parseArgs($argv);
        if ($opts === null) {
            return 1;
        }

        $plan          = $opts['plan'];
        $money         = $opts['money'];
        $rate          = $opts['rate'];
        $nper          = $opts['nper'];
        $date          = $opts['date'];
        $currentNper   = $opts['currentNper'] ?? 1;
        $principal     = $opts['principal'] ?? null;

        try {
            $repayment = new NormalRepayment();
            $result = $repayment->getResult(
                plan:         $plan,
                money:        $money,
                interestRate: $rate,
                nper:         $nper,
                currentNper:  $currentNper,
                date:         $date,
                principal:    $principal,
            );
        } catch (InvalidParameterException $e) {
            $this->error('参数错误: ' . $e->getMessage());
            return 1;
        } catch (InvalidPrincipalException $e) {
            $this->error('本金校验错误: ' . $e->getMessage());
            return 1;
        } catch (InvalidDateException $e) {
            $this->error('日期错误: ' . $e->getMessage());
            return 1;
        } catch (FinanceException $e) {
            $this->error($e->getMessage());
            return 1;
        } catch (\TypeError $e) {
            $this->error('类型错误: ' . $e->getMessage());
            return 1;
        }

        $this->printResult($plan, $money, $rate, $nper, $currentNper, $date, $result);
        return 0;
    }

    /* ------------------------------------------------------------------ */
    /* 私有方法                                                             */
    /* ------------------------------------------------------------------ */

    /**
     * 解析命令行参数，返回键值对数组；解析失败时打印帮助并返回 null。
     */
    private function parseArgs(array $argv): ?array
    {
        $opts = [];

        foreach ($argv as $i => $arg) {
            $next = $i + 1 < count($argv) ? $argv[$i + 1] : null;

            if ($arg === '--plan' && $next !== null) {
                $opts['plan'] = $next;
            } elseif ($arg === '--money' && $next !== null) {
                $opts['money'] = (int) $next;
            } elseif ($arg === '--rate' && $next !== null) {
                $opts['rate'] = (float) $next;
            } elseif ($arg === '--nper' && $next !== null) {
                $opts['nper'] = (int) $next;
            } elseif ($arg === '--nper-current' && $next !== null) {
                $opts['currentNper'] = (int) $next;
            } elseif ($arg === '--date' && $next !== null) {
                $opts['date'] = $next;
            } elseif ($arg === '--principal' && $next !== null) {
                $opts['principal'] = $this->parsePrincipalArray($next);
            } elseif ($arg === '--help' || $arg === '-h') {
                $this->printUsage();
                return null;
            }
        }

        $this->validateOpts($opts);

        return $opts;
    }

    /**
     * 将逗号分隔的字符串解析为整型数组，例如 "1300,1300,1300,1300" → [1300, 1300, 1300, 1300]
     */
    private function parsePrincipalArray(string $value): array
    {
        $parts = array_map('trim', explode(',', $value));
        $nums  = [];

        foreach ($parts as $p) {
            if (!is_numeric($p)) {
                $this->error('参数错误: --principal 必须为逗号分隔的数字列表');
                exit(1);
            }
            $nums[] = (int) $p;
        }

        return $nums;
    }

    private function validateOpts(array $opts): void
    {
        $required = ['plan', 'money', 'rate', 'nper', 'date'];

        foreach ($required as $key) {
            if (!array_key_exists($key, $opts)) {
                $this->error('缺少必需参数 --' . $key);
                $this->printUsage();
                exit(1);
            }
        }

        if (!array_key_exists('currentNper', $opts)) {
            $opts['currentNper'] = 1;
        }

        if (!in_array($opts['plan'], array_keys(self::SUPPORTED_PLANS), true)) {
            $this->error('不支持的方案: ' . $opts['plan']);
            $this->printUsage();
            exit(1);
        }

        if ($opts['plan'] === 'equalLimit' && !array_key_exists('principal', $opts)) {
            $this->error('等额本息方案必须提供 --principal 参数');
            $this->printUsage();
            exit(1);
        }
    }

    /* ------------------------------------------------------------------ */
    /* 输出格式                                                             */
    /* ------------------------------------------------------------------ */

    private function printResult(
        string $plan,
        int $money,
        float $rate,
        int $nper,
        int $currentNper,
        string $date,
        array $result
    ): void {
        $label = self::SUPPORTED_PLANS[$plan] ?? $plan;

        echo "\n" . str_repeat('=', 50) . "\n";
        echo "  还款方案: {$label} ({$plan})\n";
        echo "  贷款本金: " . number_format($money, 2) . "\n";
        echo "  月利率  : {$rate}%\n";
        echo "  总期数  : {$nper}\n";
        echo "  当前期数: {$currentNper}\n";
        echo "  起始日期: {$date}\n";
        echo str_repeat('=', 50) . "\n\n";

        $fields = [
            'shouldInterest'       => '应还利息 (元)',
            'shouldMoney'          => '应还本金 (元)',
            'surplusInterest'      => '剩余利息 (元)',
            'surplusPrincipal'     => '剩余本金 (元)',
            'rental'               => '应还总额 (元)',
            'currentRepaymentDate' => '当期还款日',
            'nextRepaymentDate'    => '下期还款日',
        ];

        foreach ($fields as $key => $label) {
            $value = $result[$key] ?? '';
            if ($key === 'nextRepaymentDate' && $value === '') {
                $value = '(最后一期，无下期)';
            } elseif (is_numeric($value)) {
                $value = number_format((float) $value, 2);
            }
            printf('  %-18s %s' . "\n", $label, $value);
        }

        echo "\n" . str_repeat('=', 50) . "\n\n";
    }

    private function printUsage(): void
    {
        echo "\n";
        echo "用法:\n";
        echo "  php vendor/bin/repayment-calc [选项]\n\n";
        echo "选项:\n";
        echo "  --plan <方案>          还款方案（必填）\n";
        echo "                         可选: beforeInterest | equalPrincipal\n";
        echo "                           | equalLimit | financingEqualPrincipal\n";
        echo "  --money <数字>         贷款本金（元，必填）\n";
        echo "  --rate <数字>          月利率（%，必填）\n";
        echo "  --nper <数字>          还款总期数（必填）\n";
        echo "  --nper-current <数字>  当前还款期数（默认 1）\n";
        echo "  --date <日期>          起始日期 YYYY-MM-DD（必填）\n";
        echo "  --principal <列表>     等额本息方案的各期本金（逗号分隔，如 1300,1300,1300,1300）\n";
        echo "  --help, -h             显示此帮助\n\n";
        echo "示例:\n";
        echo "  先息后本:\n";
        echo "    php vendor/bin/repayment-calc --plan beforeInterest --money 5200 --rate 0.5 --nper 4 --date 2021-01-15\n\n";
        echo "  等额本息:\n";
        echo "    php vendor/bin/repayment-calc --plan equalLimit --money 5200 --rate 0.5 --nper 4 --date 2021-01-15 --principal 1300,1300,1300,1300\n";
        echo "\n";
    }

    private function error(string $message): void
    {
        fwrite(STDERR, "\n错误: $message\n\n");
    }
}
