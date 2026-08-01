# MiaoChe168/FinancePkg

[![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)
[![PHP](https://img.shields.io/badge/php-%3E%3D7.1-777bb3.svg)](https://php.net)

一个面向融资租赁/分期还款的 PHP Composer 库，提供多种还款方案的金额与日期计算能力。
同时内置 CLI 测试工具（`resources/mock.php`），可直接在命令行传入参数验证计算公式。

---

## 目录

- [安装](#安装)
- [快速开始](#快速开始)
- [还款方案](#还款方案)
- [API 参考](#api-参考)
- [CLI 测试工具](#cli-测试工具)
- [异常处理](#异常处理)
- [项目结构](#项目结构)
- [已知问题](#已知问题)
- [许可](#许可)

---

## 安装

```bash
composer require miaochen168/financepkg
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
| `$argv[0]` | 类文件 | 当前实现固定为入口文件名 |
| `$argv[1]` | 还款方案方法名 | 如 `getEqualPrincipal`、`getBeforeInterest`、`getEqualLimit` |
| `$argv[2]` | 贷款本金 | 数字 |
| `$argv[3]` | 月利率 | 数字 |
| `$argv[4]` | 总期数 | 数字 |

### 示例

```bash
php resources/mock.php mock.php getEqualPrincipal 5200 0.5 10
```

### 参数校验

`mock.php` 内建了三层参数检查函数：

| 函数 | 检查内容 |
|---|---|
| `checkRequire()` | 参数数量是否足够（argc > 1） |
| `checkNum()` | 所有参数是否为数字 |
| `check()` | 综合校验，任一不通过则返回错误信息 |

### 实现说明

- 调用 `Repayment(new Date())` 和 `Financing(new Date())` 计算还款计划
- 当前 `test()` 中**结果被硬编码**为 `getEqualPrincipal(5200, 0.5, 10, '2011-02-02')`，方案切换逻辑（动态调用 `$repayment->$plan(...)` / `$finance->$plan(...)`）已被注释
- 如需启用动态方案调用，取消注释 `test()` 中被注释的代码段即可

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
├── src/Finance/                           # ✅ 正式包代码（PSR-4 自动加载）
│   ├── CustomerRepayment/
│   │   └── NormalRepayment.php            # 还款入口类
│   ├── CustomerRepaymentAbstract/         # 四种还款方案实现
│   │   ├── BeforeInterestAbstract.php     # 先息后本
│   │   ├── EqualLimitAbstract.php         # 等额本息
│   │   ├── EqualPrincipalAbstract.php     # 等本等息
│   │   └── FinancingEqualPrincipalAbstract.php # 融资等本等息
│   ├── Exceptions/
│   │   ├── Exception.php                  # 异常基类
│   │   ├── InvalidParameterException.php
│   │   ├── InvalidPrincipalException.php
│   │   └── InvalidDateException.php
│   ├── RepaymentInterface/
│   │   └── RepaymentInterface.php         # 还款计算接口
│   ├── RepaymentTrait/
│   │   ├── CheckParameterTrait.php        # 期数/日期/方案参数校验
│   │   ├── CheckPrincipalTrait.php        # 本金校验
│   │   ├── NperInterestTrait.php          # 期利息计算
│   │   ├── RepaymentDateTrait.php         # 还款日期计算
│   │   └── ResultTrait.php                # getResult 统一封装
│   └── Util/
│       └── DateTrait.php                  # 日期验证与月份加减工具
│
├── resources/                             # 业务/历史遗留代码
│   ├── Customer/                          # 客户管理（提醒、还款明细、贷款申请）
│   ├── FinanceAbstract/                   # 融资/还款/资质 抽象层
│   ├── FinanceAbstractModel/              # 抽象数据模型
│   ├── FinanceInterface/                  # 业务接口定义
│   ├── FinanceInterfaceModel/             # 接口模型
│   ├── FinanceTableMappings/              # 数据库表映射（12 个）
│   ├── FinanceTrait/                      # 业务逻辑 Trait
│   ├── FinanceTraitModel/                 # Trait 配套模型
│   ├── Date.php                           # 独立日期工具类
│   ├── Financing.php                      # 还款计划计算（历史）
│   ├── Repayment.php                      # 还款计算（历史，与 src/ 功能重叠）
│   ├── mock.php                           # CLI 还款公式测试工具（仅 CLI 模式）
│   └── *.process.control.php              # 合作方业务控制器
│
├── Test.php                               # 使用示例
├── composer.json
└── .gitignore
```

> ⚠️ **重要提示**：`resources/` 下的代码**不在 PSR-4 自动加载范围内**，使用时需要手动 `require` 引入。其中 `Financing.php` / `Repayment.php` 的计算逻辑与 `src/` 下的还款方案类功能重叠。`Old/` 目录中的代码为历史遗留版本。

---

## 已知问题

| # | 问题 | 影响 |
|---|---|---|
| 1 | `resources/` 下的代码不在自动加载路径内，需手动引入 | 使用该部分代码时需额外编写引入逻辑 |
| 2 | `resources/` 与 `src/` 存在功能重叠（还款计算、日期工具），命名空间不一致 | 易造成维护混淆 |
| 3 | `Old/` 目录中的历史遗留代码未标记废弃 | 使用者难以判断哪些代码已不再维护 |
| 4 | 异常类未覆盖 PHP 7+ 的 `Throwable` 类型声明，`getMessage()` 内容为空时排查困难 | 调试信息不足 |
| 5 | PHP 最低版本为 7.1，已接近 EOL，建议评估是否需要提升 | 可能缺少部分现代 PHP 特性支持 |
| 6 | `mock.php` 中 `test()` 函数结果被硬编码，方案动态调用逻辑已注释 | CLI 工具无法按参数切换还款方案，失去原有设计意图 |
| 7 | `mock.php` 的 `checkNum()` 只检查了最后一个参数的类型，前面的参数（除前两项）未真正逐个校验 | 参数类型检查不完整 |
| 8 | `BeforeInterestAbstract::surplusInterest()` 返回总利息而非剩余利息（代码中正确逻辑被注释） | 先息后本方案的剩余利息计算结果与实际业务预期不符 |

---

## 许可

MIT
