# MiaoChe168/FinancePkg

[![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)
[![PHP](https://img.shields.io/badge/php-%3E%3D7.1-777bb3.svg)](https://php.net)

一个面向融资租赁/分期还款的 PHP Composer 库，提供多种还款方案的金额与日期计算能力。

---

## 目录

- [版本信息](#版本信息)
- [安装](#安装)
- [快速开始](#快速开始)
- [还款方案](#还款方案)
- [API 参考](#api-参考)
- [CLI 测试工具](#cli-测试工具)
- [异常处理](#异常处理)
- [项目结构](#项目结构)
- [许可](#许可)

---

## 版本信息

| 项 | 值 |
|---|---|
| 当前分支 | `v1` |
| 当前版本 | `1.0.0`（已打 tag） |
| PHP 要求 | ≥ 7.1 |
| 远端 | `git@gitee.com:miaoche168/FinancePkg.git` |

`v1` 分支为 1.x 系列：`composer` 将分支 `v1` 解析为 `1.x-dev`。

---

## 安装

本包未发布到 Packagist，需要先配置仓库源为 Gitee VCS。

### 依赖 1.0.0 正式版（推荐）

```bash
composer config repositories.financepkg vcs git@gitee.com:miaoche168/FinancePkg.git
composer require miaoche168/financepkg:^1.0
```

### 依赖 v1 分支（持续跟随开发）

```bash
composer config repositories.financepkg vcs git@gitee.com:miaoche168/FinancePkg.git
composer require miaoche168/financepkg:1.x-dev
```

> ⚠️ 注意：分支 `v1` 不能使用 `dev-v1` 约束（不匹配），必须使用 `1.x-dev` 或 `v1.x-dev`。

### 本地 Path 仓库（开发调试）

```json
{
    "repositories": [
        {
            "type": "path",
            "url": "../FinancePkg"
        }
    ],
    "require": {
        "miaoche168/financepkg": "1.x-dev"
    }
}
```

> **PHP 版本要求**：≥ 7.1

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
        'equalLimit',        // 还款方案
        5200,                // 贷款本金（元）
        0.5,                 // 月利率（%）
        4,                   // 总期数
        4,                   // 当前期数
        '2021-01',           // 起始年月
        [1300, 1300, 1300, 1300]  // 各期已还利息（仅 equalLimit 需要）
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

---

## 还款方案

| 方案参数值 | 名称 | 说明 |
|---|---|---|
| `beforeInterest` | 先息后本 | 每月仅还利息，最后一期偿还全部本金 |
| `equalPrincipal` | 等本等息 | 每月偿还固定本金 + 固定利息（按月利率 × 本金计算） |
| `equalLimit` | 等额本息 | 每月还款总额相同，本金与利息比例逐期变化 |
| `financingEqualPrincipal` | 融资等本等息 | 等本等息的融资场景变体 |

---

## API 参考

### NormalRepayment::getResult()

核心入口方法，返回指定方案在指定期数的还款计算结果。

#### 参数

| 参数 | 类型 | 必填 | 说明 |
|---|---|---|---|
| `plan` | `string` | 是 | 还款方案，见上方表格 |
| `money` | `int` | 是 | 贷款本金（元） |
| `interestRate` | `float` | 是 | 月利率（%），如 0.5 表示月息 0.5% |
| `nper` | `int` | 是 | 还款总期数 |
| `currentNper` | `int` | 是 | 当前期数（从 1 开始） |
| `date` | `string` | 是 | 起始年月，格式 `YYYY-MM` |
| `principal` | `array\|null` | 否 | 各期已还利息明细，仅 `equalLimit` 方案需要，长度须等于 `nper` |

#### 返回值

```php
[
    'shouldInterest'      => float,  // 当期应还利息
    'shouldMoney'         => float,  // 当期应还本金
    'surplusInterest'     => float,  // 剩余利息
    'surplusPrincipal'    => float,  // 剩余本金
    'rental'              => float,  // 当期应还总额（本金 + 利息）
    'currentRepaymentDate' => string, // 当期还款日期
    'nextRepaymentDate'   => string,  // 下期还款日期
]
```

### 还款接口（RepaymentInterface）

每个还款方案抽象类均实现 `MiaoChe168\Finance\RepaymentInterface\RepaymentInterface`：

```php
interface RepaymentInterface
{
    public function shouldInterest(int $money, float $interestRate, int $nper, int $currentNper);
    public function shouldMoney(int $money, int $nper, int $currentNper);
    public function surplusInterest(int $money, float $interestRate, int $nper, int $currentNper): float;
    public function surplusPrincipal(int $money, int $nper, int $currentNper);
    public function rental(int $money, float $interest, int $nper, int $currentNper);
    public function currentRepaymentDate(int $currentNper, string $date);
    public function nextRepaymentDate(int $nper, int $currentNper, string $date);
}
```

---

## CLI 测试工具

`resources/mock.php` 是一个仅供 CLI 模式使用的计算公式测试入口，通过命令行参数直接调用 `Financing` 和 `Repayment` 类进行验算。

### 参数格式

```bash
php resources/mock.php <class> <method> <money> <interest> <nper>
```

| 位置 | 参数 | 说明 |
|---|---|---|
| `$argv[0]` | 类文件 | 入口文件名 |
| `$argv[1]` | 还款方案方法名 | 如 `getEqualPrincipal`、`getBeforeInterest`、`getEqualLimit` |
| `$argv[2]` | 贷款本金 | 数字 |
| `$argv[3]` | 月利率 | 数字 |
| `$argv[4]` | 总期数 | 数字 |

### 示例

```bash
php resources/mock.php mock.php getEqualPrincipal 5200 0.5 10
```

---

## 异常处理

| 异常类 | 触发场景 |
|---|---|
| `InvalidParameterException` | 期数不合法（`nper <= 0`、`currentNper < 0` 或 `currentNper > nper`）；方案名不在支持的四种之中 |
| `InvalidPrincipalException` | 等额本息方案下，已还利息数组长度与期数不匹配，或金额校验不通过 |
| `InvalidDateException` | 日期格式无效，无法解析为合法年月 |

所有异常均继承自 `MiaoChe168\Finance\Exceptions\Exception`（PHP 内置 `Exception` 的包装）。

---

## 项目结构

```
FinancePkg/
├── src/Finance/                           # 正式包代码（PSR-4 自动加载）
│   ├── CustomerRepayment/
│   │   └── NormalRepayment.php            # 还款入口类
│   ├── CustomerRepaymentAbstract/         # 四种还款方案实现
│   │   ├── BeforeInterestAbstract.php     # 先息后本
│   │   ├── EqualLimitAbstract.php         # 等额本息
│   │   ├── EqualPrincipalAbstract.php     # 等本等息
│   │   └── FinancingEqualPrincipalAbstract.php # 融资等本等息
│   ├── Exceptions/                        # 自定义异常
│   ├── RepaymentInterface/                # 还款计算接口
│   ├── RepaymentTrait/                    # 功能 Trait（校验、日期、利息计算）
│   └── Util/
│       └── DateTrait.php                  # 日期验证与月份加减工具
├── resources/                             # 业务/历史遗留代码
│   ├── Customer/                          # 客户管理
│   ├── FinanceAbstract/                   # 融资/还款/资质 抽象层
│   ├── FinanceAbstractModel/              # 抽象数据模型
│   ├── FinanceInterface/                  # 业务接口定义
│   ├── FinanceInterfaceModel/             # 接口模型
│   ├── FinanceTableMappings/              # 数据库表映射
│   ├── FinanceTrait/                      # 业务逻辑 Trait
│   ├── FinanceTraitModel/                 # Trait 配套模型
│   ├── Date.php                           # 独立日期工具类
│   ├── Financing.php                      # 还款计划计算（历史）
│   ├── Repayment.php                      # 还款计算（历史，与 src/ 功能重叠）
│   ├── mock.php                           # CLI 还款公式测试工具
│   └── *.process.control.php              # 合作方业务控制器
├── Test.php                               # 使用示例
├── composer.json
└── .gitignore
```

> ⚠️ **注意**：`resources/` 下的代码不在 PSR-4 自动加载范围内，使用时需要手动 `require` 引入。其中 `Financing.php` / `Repayment.php` 的计算逻辑与 `src/` 下的还款方案类功能重叠，为历史遗留版本。

---

## 许可

MIT
