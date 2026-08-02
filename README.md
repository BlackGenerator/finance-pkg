# MiaoChe168/FinancePkg

[![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)
[![PHP](https://img.shields.io/badge/php-%3E%3D8.4-777bb3.svg)](https://php.net)
[![PHPUnit](https://img.shields.io/badge/tests-PHPUnit%2011-8a2be2.svg)](tests)
[![Gitee CI](https://gitee.com/miaoche168/FinancePkg/badge/ci.svg?theme=flat)](https://gitee.com/miaoche168/FinancePkg/actions)
[![GitHub Actions](https://github.com/miaoche168/FinancePkg/actions/workflows/ci.yml/badge.svg)](https://github.com/miaoche168/FinancePkg/actions/workflows/ci.yml)

一个面向融资租赁/分期还款的 PHP Composer 库，提供多种还款方案的金额与日期计算能力。
**v2 版本**：PHP 8.4+，内置 CLI 工具与 PHPUnit 测试套件。

---

## 目录

- [版本信息](#版本信息)
- [安装](#安装)
- [快速开始](#快速开始)
- [还款方案](#还款方案)
- [API 参考](#api-参考)
- [CLI 工具](#cli-工具)
- [单元测试](#单元测试)
- [代码质量报告](#代码质量报告)
- [异常处理](#异常处理)
- [持续集成（Gitee CI）](#持续集成gitee-ci)
- [项目结构](#项目结构)
- [许可](#许可)

---

## 版本信息

| 项 | v1 | v2（当前） |
|---|---|---|
| 分支 | `v1` | `v2` |
| 版本 | `1.0.0` | `2.0` |
| PHP 要求 | ≥ 7.1 | **≥ 8.4** |
| 测试框架 | 无 | **PHPUnit 11**（77 测试 / 141 断言） |
| CLI 工具 | `resources/mock.php`（手动） | **`bin/repayment-calc`**（Composer 注册） |
| 代码覆盖率 | 无 | **90.1%**（行覆盖率） |
| CI 流水线 | 无 | Gitee CI + GitHub Actions |
| 语法检查 | 无 | `parallel-lint` |
| 代码质量报告 | 无 | `CODE_QUALITY_REPORT.md` |
| 历史遗留代码 | `resources/` 目录 | 已移除，仅保留核心 `src/` |

---

## 安装

### 依赖 2.x 稳定版

```bash
composer config repositories.financepkg vcs git@gitee.com:miaoche168/FinancePkg.git
composer require miaoche168/financepkg:^2.0
```

> **PHP 版本要求**：≥ 8.4

### 依赖 v2 分支（持续跟随开发）

```bash
composer config repositories.financepkg vcs git@gitee.com:miaoche168/FinancePkg.git
composer require miaoche168/financepkg:2.x-dev
```

### 升级 v1 → v2

v2 相对于 v1 不向后兼容，升级时需注意：

| 变更 | 说明 |
|---|---|
| PHP 版本 | 从 ≥7.1 提升至 **≥8.4** |
| `resources/` 目录 | 已移除（历史代码，不在 PSR-4 范围内） |
| CLI 工具 | `resources/mock.php` 替换为 `bin/repayment-calc` |
| 测试 | 新增 PHPUnit 11 测试套件（非运行时依赖） |

---

## 快速开始

```php
<?php
require 'vendor/autoload.php';

use MiaoChe168\Finance\CustomerRepayment\NormalRepayment;
use MiaoChe168\Finance\Exceptions\InvalidParameterException;
use MiaoChe168\Finance\Exceptions\InvalidPrincipalException;
use MiaoChe168\Finance\Exceptions\InvalidDateException;

$repayment = new NormalRepayment();

try {
    $result = $repayment->getResult(
        plan:         'equalLimit',     // 还款方案
        money:        5200,             // 贷款本金（元）
        interestRate: 0.5,              // 月利率（%）
        nper:         4,                // 总期数
        currentNper:  4,                // 当前期数
        date:         '2021-01-15',     // 起始日期 YYYY-MM-DD
        principal:    [1300, 1300, 1300, 1300],  // 各期本金（仅 equalLimit 需要）
    );

    print_r($result);
} catch (InvalidParameterException $e) {
    echo '参数错误: ' . $e->getMessage();
} catch (InvalidPrincipalException $e) {
    echo '本金校验错误: ' . $e->getMessage();
} catch (InvalidDateException $e) {
    echo '日期错误: ' . $e->getMessage();
}
```

### 返回值结构

```php
[
    'shouldInterest'       => float,  // 当期应还利息
    'shouldMoney'          => float,  // 当期应还本金
    'surplusInterest'      => float,  // 剩余利息
    'surplusPrincipal'     => float,  // 剩余本金
    'rental'               => float,  // 当期应还总额
    'currentRepaymentDate' => string, // 当期还款日期
    'nextRepaymentDate'    => string, // 下期还款日期
]
```

---

## 还款方案

| 方案参数值 | 名称 | 说明 |
|---|---|---|
| `beforeInterest` | 先息后本 | 每月仅还利息，最后一期偿还全部本金 |
| `equalPrincipal` | 等本等息 | 每月偿还固定本金 + 固定利息（按月利率 × 本金计算） |
| `equalLimit` | 等额本息 | 每月还款总额相同，本金与利息比例逐期变化（须传入 principal） |
| `financingEqualPrincipal` | 融资等本等息 | 等本等息的融资场景变体 |

---

## API 参考

### NormalRepayment::getResult()

| 参数 | 类型 | 必填 | 说明 |
|---|---|---|---|
| `plan` | `string` | 是 | 还款方案，见上方表格 |
| `money` | `int` | 是 | 贷款本金（元） |
| `interestRate` | `float` | 是 | 月利率（%），如 0.5 表示月息 0.5% |
| `nper` | `int` | 是 | 还款总期数 |
| `currentNper` | `int` | 是 | 当前期数（从 1 开始） |
| `date` | `string` | 是 | 起始日期，格式 `YYYY-MM-DD` |
| `principal` | `?array` | 否 | 各期本金明细，仅 `equalLimit` 方案必填，长度须等于 `nper` |

### RepaymentInterface

每个还款方案抽象类均实现 `MiaoChe168\Finance\RepaymentInterface\RepaymentInterface`：

```php
interface RepaymentInterface
{
    public function shouldInterest(int $money, float $interestRate, int $nper, int $currentNper);
    public function shouldMoney(int $money, int $nper, int $currentNper);
    public function surplusInterest(int $money, float $interestRate, int $nper, int $currentNper): float;
    public function surplusPrincipal(int $money, int $nper, int $currentNper);
    public function rental(int $money, float $interestRate, int $nper, int $currentNper);
    public function currentRepaymentDate(int $currentNper, string $date);
    public function nextRepaymentDate(int $nper, int $currentNper, string $date);
}
```

---

## CLI 工具

`bin/repayment-calc` 是一个 Composer 注册的命令行工具，用于快速验算还款公式。

### 安装

`composer install` 后自动在 `vendor/bin/repayment-calc` 生成可执行入口。

### 用法

```bash
# 先息后本
php vendor/bin/repayment-calc --plan beforeInterest --money 5200 --rate 0.5 --nper 4 --date 2021-01-15

# 等额本息（须传入 principal）
php vendor/bin/repayment-calc --plan equalLimit --money 5200 --rate 0.5 --nper 4 --date 2021-01-15 --principal 1300,1300,1300,1300

# 指定当前期数
php vendor/bin/repayment-calc --plan beforeInterest --money 5200 --rate 0.5 --nper 4 --date 2021-01-15 --nper-current 3

# 显示帮助
php vendor/bin/repayment-calc --help
```

### 参数

| 参数 | 必填 | 说明 |
|---|---|---|
| `--plan` | 是 | 还款方案：`beforeInterest` / `equalPrincipal` / `equalLimit` / `financingEqualPrincipal` |
| `--money` | 是 | 贷款本金（元） |
| `--rate` | 是 | 月利率（%） |
| `--nper` | 是 | 还款总期数 |
| `--nper-current` | 否 | 当前期数，默认 1 |
| `--date` | 是 | 起始日期 `YYYY-MM-DD` |
| `--principal` | 否 | 等额本息方案的各期本金（逗号分隔），仅 `equalLimit` 必填 |

### 输出示例

```
==================================================
  还款方案: 先息后本 (beforeInterest)
  贷款本金: 5,200.00
  月利率  : 0.5%
  总期数  : 4
  当前期数: 1
  起始日期: 2021-01-15
==================================================

  应还利息 (元)    26.00
  应还本金 (元)    0.00
  剩余利息 (元)    104.00
  剩余本金 (元)    5,200.00
  应还总额 (元)    26.00
  当期还款日       2021-02-14
  下期还款日       2021-03-16

==================================================
```

---

## 单元测试

项目使用 PHPUnit 11，覆盖所有 4 种还款方案的金额计算与参数校验。

```bash
# 运行测试
php vendor/bin/phpunit tests --no-coverage
```

### 测试覆盖

| 测试文件 | 测试数 | 覆盖内容 |
|---|---|---|
| `BeforeInterestTest` | 11 | 先息后本金额计算 + 异常 |
| `EqualPrincipalTest` | 9 | 等本等息金额计算 + 异常 |
| `FinancingEqualPrincipalTest` | 10 | 融资等本等息 + 异常 |
| `EqualLimitTest` | 12 | 等额本息 + principal 校验异常 |
| `RepaymentTestCase`（通用） | 21 | 结构校验、参数异常、日期异常 |
| `RepaymentCalculatorTest` | 13 | CLI 工具参数解析、执行、输出 |
| **合计** | **77** | 141 条断言 |

---

## 代码质量报告

项目已完成全量代码质量分析，报告见 [`CODE_QUALITY_REPORT.md`](CODE_QUALITY_REPORT.md)。

### 已知问题概览

| 严重度 | 数量 | 涉及文件 |
|---|---|---|
| Critical | 6 | `EqualLimitAbstract.php`（4）、`DateTrait.php`（2） |
| High | 1 | `RepaymentCalculator.php` |
| Medium | 2 | `RepaymentCalculator.php` |
| Major | 5 | `DateTrait.php`、`EqualLimitAbstract.php` |
| Minor | 4 | 多个文件 |

### 核心 Critical 问题

| # | 文件 | 问题 |
|---|---|---|
| 1 | `EqualLimitAbstract.php` | `static $principal` 跨实例共享，并发下数据互相覆盖 |
| 2 | `EqualLimitAbstract.php` | `for ($i<=$count)` 循环越界，数组偏移溢出 |
| 3 | `EqualLimitAbstract.php` | `surplusInterest()` 忽略 `$currentNper`，始终返回总利息 |
| 4 | `EqualLimitAbstract.php` | `surplusPrincipal()` 永远返回原始金额，剩余本金计算完全错误 |
| 5 | `DateTrait.php` | `dateAddMonth()` 用 `+30 天` 模拟加一个月，每月漂移 1–2 天 |
| 6 | `DateTrait.php` | 月末截断缺失（1月31日 → 2月结果不可能是31日） |

### 完整报告

详见 [`CODE_QUALITY_REPORT.md`](CODE_QUALITY_REPORT.md)，包含每项问题的代码行号、严重度、影响分析及修复建议。

> ⚠️ 注意：`EqualLimitAbstract` 虽测试覆盖率 100%，但其 `surplusInterest()` 和 `surplusPrincipal()` 的业务逻辑本身有误，覆盖率无法发现逻辑缺陷。建议在修复逻辑后重新设计对应测试。

---

## 异常处理

| 异常类 | 触发场景 |
|---|---|
| `InvalidParameterException` | 期数不合法（`nper <= 0`、`currentNper < 0` 或 `currentNper > nper`）；方案名不在支持的四种之中 |
| `InvalidPrincipalException` | 等额本息方案下，`principal` 数组长度与 `nper` 不匹配，或总和与 `money` 不一致 |
| `InvalidDateException` | 日期格式无效，无法解析为合法年月日 |

所有异常均继承自 `MiaoChe168\Finance\Exceptions\Exception`（PHP 内置 `Exception` 的包装）。

---

## 持续集成（Gitee CI）

项目配置了 Gitee 流水线（`.gitee-ci.yml`），每次 push 到 `master` 或 `main` 分支自动触发。

### 流水线 Stage

| Stage | Step | 作用 |
|---|---|---|
| 构建镜像 | 构建 Docker 镜像 | 基于 `Dockerfile` 构建 PHP 8.4 + Xdebug 镜像，推送到阿里云 ACR |
| 单元测试 | PHPUnit 11 | 运行 77 个测试，生成 `testdox-html` 报告 |
| 代码检查 | PHP 语法检查 | `parallel-lint` 并行检查 `src/` 和 `tests/` |
| 覆盖率报告 | 生成报告 | 自动触发，`coverage.xml` + HTML，上传为 artifacts |
| 构建制品 | 打包 | `tar.gz` 包含 `src/`、`bin/`、配置文件、README |
| 发布 | 手动触发 | `publish@release_artifacts`，版本号自动递增 |

### 前提条件

流水线使用**阿里云容器镜像服务（ACR）**作为镜像仓库。需要在 Gitee 仓库设置中添加以下环境变量：

| 变量名 | 说明 | 获取方式 |
|---|---|---|
| `${ACR_USERNAME}` | ACR 用户名 | 阿里云账号全名，如 `tuqian@hotmail.com` |
| `${ACR_PASSWORD}` | ACR 密码 | ACR 控制台 → 访问凭证 → 设置固定密码 |

> 设置路径：Gitee 仓库 → 管理 → 流水线 → 环境变量。密码建议使用**加密变量**。

### 镜像说明

流水线使用自定义 Docker 镜像（`Dockerfile`），基于 `php:8.4-cli` 预装：

- Xdebug 3.x（覆盖率驱动，`xdebug.mode=coverage`）
- Composer（最新版）
- git、unzip、zip 扩展

镜像通过 `build@docker` 构建并推送到 ACR，后续 Stage 通过 `execute@docker` 拉取复用。

### 覆盖率报告

由于自定义镜像已预装 Xdebug，覆盖率 Stage 可正常生成报告，且为**自动触发**。

配置文件见：[`Dockerfile`](Dockerfile) | [`.gitee-ci.yml`](.gitee-ci.yml)

---

## GitHub Actions

项目同时支持 GitHub Actions 流水线，配置文件见 [`.github/workflows/ci.yml`](.github/workflows/ci.yml)。

### 触发条件

push / pull_request → `master`、`main` 分支

### Jobs

| Job | 作用 |
|---|---|
| `test` | PHP 语法检查 + PHPUnit 单元测试 + 覆盖率报告 + 上传 artifacts |
| `static-analysis` | PHPStan 静态分析（`continue-on-error: true`） |
| `build` | 打包制品（依赖 `test` 通过后执行） |

### 与 Gitee CI 的区别

| 特性 | Gitee CI | GitHub Actions |
|---|---|---|
| 镜像 | 自定义 Docker 镜像（ACR + Xdebug） | `shivammathur/setup-php` 官方 action |
| 覆盖率 | ✅ 支持（Xdebug 预装） | ✅ 支持（`coverage: xdebug`） |
| 静态分析 | ❌ 未配置 | ✅ PHPStan（选装） |
| 制品上传 | 流水线内 artifacts | `actions/upload-artifact` |
| 触发 | push / 手动 | push / pull_request |

> 徽章使用前提：`miaoche168/FinancePkg` 仓库已同步到 GitHub。若未同步，徽章链接无效，但流水线配置本身可直接使用。

---

## 项目结构

```
FinancePkg/
├── bin/
│   └── repayment-calc              # CLI 工具入口
├── src/Finance/                    # 正式包代码（PSR-4 自动加载）
│   ├── Console/
│   │   └── RepaymentCalculator.php # CLI 工具核心类
│   ├── CustomerRepayment/
│   │   └── NormalRepayment.php     # 还款入口类
│   ├── CustomerRepaymentAbstract/  # 四种还款方案实现
│   │   ├── BeforeInterestAbstract.php
│   │   ├── EqualLimitAbstract.php
│   │   ├── EqualPrincipalAbstract.php
│   │   └── FinancingEqualPrincipalAbstract.php
│   ├── Exceptions/                 # 自定义异常
│   │   ├── Exception.php
│   │   ├── InvalidParameterException.php
│   │   ├── InvalidPrincipalException.php
│   │   └── InvalidDateException.php
│   ├── RepaymentInterface/
│   │   └── RepaymentInterface.php  # 还款计算接口
│   ├── RepaymentTrait/             # 功能 Trait
│   │   ├── CheckParameterTrait.php # 期数/日期/方案参数校验
│   │   ├── CheckPrincipalTrait.php # 本金校验
│   │   ├── NperInterestTrait.php   # 期利息计算
│   │   ├── RepaymentDateTrait.php  # 还款日期计算
│   │   └── ResultTrait.php         # getResult 统一封装
│   └── Util/
│       └── DateTrait.php           # 日期验证与月份加减工具
├── tests/                          # PHPUnit 测试
│   ├── RepaymentTestCase.php       # 公共测试基类
│   ├── BeforeInterestTest.php
│   ├── EqualLimitTest.php
│   ├── EqualPrincipalTest.php
│   └── FinancingEqualPrincipalTest.php
├── Test.php                        # 手动演示脚本
├── CODE_QUALITY_REPORT.md          # 代码质量分析报告
├── Dockerfile                      # 流水线 Docker 镜像（PHP 8.4 + Xdebug）
├── .gitee-ci.yml                   # Gitee 流水线配置
├── composer.json
└── .gitignore
```

---

## 许可

MIT
