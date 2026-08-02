# 代码质量分析报告

> 项目：`MiaoChe168/FinancePkg`
> 分析日期：2026-08-02
> 分析范围：`src/Finance/`（核心业务代码）
> 分析工具：人工 + PHPUnit 11.5.56 覆盖率扫描
> 环境：PHP 8.4.24 + Xdebug 3.5.3

---

## 目录

- [一、EqualLimitAbstract.php（Critical · 4 项）](#一equalLimitAbstractphpcritical--4-项)
- [二、DateTrait.php（Critical · 2 项 + Major · 3 项）](#二datetraitphpcritical--2-项--major--3-项)
- [三、RepaymentCalculator.php（High · 1 项 + Medium · 2 项）](#三repaymentcalculatorphphigh--1-项--medium--2-项)
- [四、其他 Minor 问题（4 项）](#四其他-minor-问题4-项)
- [五、覆盖率概况](#五覆盖率概况)
- [六、优先级建议](#六优先级建议)

---

## 一、EqualLimitAbstract.php（Critical · 4 项）

### #1 静态属性导致并发数据覆盖

- **位置**：L15
- **代码**：`protected static $principal;`
- **描述**：`$principal` 为 `static` 属性，由 `init()` 通过 `static::$principal = $principal` 赋值。所有 `EqualLimitAbstract` 子类的实例共享同一个 `$principal`，并发请求（如 Swoole / CLI 多进程 / 多请求同时调用）会相互覆盖数据。
- **影响**：在高并发场景下，A 用户的等额本息计划会被 B 用户的计划覆盖，导致金额计算错误。

**修复建议**：
```php
// 改为实例属性
protected array $principal = [];
public function init(array $principal): void
{
    $this->principal = $principal;
}
// 所有 self::$principal → $this->principal
```

---

### #2 循环越界 —— off-by-one

- **位置**：L63
- **代码**：`for ($i=0; $i<=$count; $i++)`
- **描述**：`$count = count(self::$principal)`，数组下标范围是 `0 ~ $count - 1`。`$i<=$count` 使循环在 `$i == $count` 时多执行一次，此时 `self::$principal[$count]` 返回 `null`（PHP 8.0+ 触发 `Warning`）。若 `$currentNper - 1 == $count`，函数直接 `return null`。

**修复建议**：`$i<=$count` → `$i<$count`

---

### #3 surplusInterest() 完全忽略 $currentNper

- **位置**：L79–99
- **代码**：
  ```php
  $sum = $money;
  for ($i=0; $i<$count-1; $i++) {
      $data -= self::$principal[$i];
      $sum += $data;
  }
  return $this->nperInterest($sum, $interestRate);
  ```
- **描述**：`$currentNper` 参数完全未参与计算。无论查询哪一期的剩余利息，返回值都是同一个固定值（所有期利息之和）。注释中（L91–98）存在被注释掉的正确实现逻辑。

**修复建议**：恢复注释中的正确逻辑，将 `$currentNper` 纳入剩余期数计算：
```php
// 正确逻辑（来自注释）
$array = $money;
for ($j=0; $j<$currentNper-1; $j++) {
    $money -= self::$principal[$j];
    $array += $money;
}
return $currentNper == 1
    ? $this->nperInterest($sum - $money, $interestRate)
    : $this->nperInterest($sum - $array, $interestRate);
```

---

### #4 surplusPrincipal() 永远返回原始金额

- **位置**：L109–124
- **代码**：`return $money;`（L124）
- **描述**：整个方法体只有 `return $money`，剩余本金永远是原始贷款金额。无论已还几期，剩余本金从不变化。注释（L111–122）中存在正确的实现逻辑。

**修复建议**：恢复注释中的正确逻辑（注意修掉其中同样的 `$i<=$count` 越界）：
```php
if ($currentNper == 1) {
    return $money;
} else {
    $count = count(self::$principal);
    $data = $money;
    for ($i=0; $i<$count; $i++) {       // ← 原为 $i<=$count，需修正
        $data -= self::$principal[$i];
        if ($i == $currentNper - 2) {
            return $data;
        }
    }
}
```

---

## 二、DateTrait.php（Critical · 2 项 + Major · 3 项）

### #5 dateAddMonth() 用 "+30 天" 模拟加一个月

- **位置**：L35
- **代码**：`date('Y-m-d', strtotime('+' . (30 * $number) . ' day', strtotime($date)))`
- **描述**：方法名为 `dateAddMonth`，注释写"获取30天后的日期"，但实际使用 30 天 × N 来模拟月偏移。每月长度不同，30 天与真实月份之间每月漂移 0–2 天，累计后偏差可达 1 个月以上。

| 起始日期 | `dateAddMonth($date, 1)`（30天） | 实际 1 个月后 | 偏差 |
|---|---|---|---|
| `2024-01-31` | `2024-03-01` | `2024-02-29` | +1 天 + 跨月 |
| `2024-02-15` | `2024-03-16` | `2024-03-15` | +1 天 |
| `2024-05-15` | `2024-06-14` | `2024-06-15` | −1 天 |

**影响**：还款日期每月漂移，最终与银行对账日不符。

**修复建议**：
```php
public static function dateAddMonth(string $date, int $number): string
{
    if (!self::isValid($date)) {
        throw new InvalidDateException('Invalid date: ' . $date);
    }
    if ($number <= 0) {
        return $date;
    }
    $dt   = new \DateTime($date);
    $last = (int) $dt->format('t');  // 源月最后一天
    $dt->modify("+$number month");
    // 月末截断：如 1月31日→2月28日，而不是 3月2日
    if ((int) $dt->format('j') < $last) {
        $dt->modify('last day of this month');
    }
    return $dt->format('Y-m-d');
}
```

---

### #6 跨月月末处理错误

- **位置**：L35（同上）
- **描述**：`strtotime('+1 month', strtotime('2024-01-31'))` 结果为 `2024-03-02`（2月31日回滚），30 天方案同样有问题。正确方案应在修正后做"月末截断"。

---

### #7 verification() 无数组长度检查

- **位置**：L16–17
- **代码**：
  ```php
  $dateArray = explode($delimiter, $date);
  return checkdate(intval($dateArray[1]), intval($dateArray[2]), intval($dateArray[0]));
  ```
- **描述**：如果输入不含分隔符（如 `"20240101"`），`$dateArray[1]` 和 `$dateArray[2]` 为 `null`，`intval(null) = 0`，而 `checkdate(0, 0, 2024)` 在 PHP 中返回 `true`。畸形输入绕过校验。

**修复建议**：
```php
public static function isValid(string $date, string $delimiter = '-'): bool
{
    $parts = explode($delimiter, $date);
    if (count($parts) !== 3) {
        return false;
    }
    [$y, $m, $d] = array_map('intval', $parts);
    return checkdate($m, $d, $y);
}
```

---

### #8 checkdate(0, 0, Y) 返回 true

- **位置**：L17
- **描述**：PHP 的 `checkdate()` 在 month=0 或 day=0 时返回 `true`（行为不一致于文档），畸形输入如 `"x-0-0"` 会通过校验。

---

### #9 负数 number 静默返回原日期

- **位置**：L32–33, L52–53
- **描述**：`$number <= 0` 时直接 `return $date`，不区分 `0`（无操作合理）和负数（应是错误）。

---

## 三、RepaymentCalculator.php（High · 1 项 + Medium · 2 项）

### #10 exit(1) 绕过 run() 的异常处理

- **位置**：L140, L156, L167, L173
- **代码**：`validateOpts()` 和 `parsePrincipalArray()` 中多处 `exit(1)`
- **描述**：`run()` 方法的 L58–84 有完整的 `catch` 块（捕获 `InvalidParameterException`、`InvalidPrincipalException`、`InvalidDateException`、`TypeError`），但 `exit(1)` 直接终止进程，这些 `catch` 块完全无法执行。异常路径和校验路径的处理方式不一致。

**修复建议**：
```php
// validateOpts() 中
throw new InvalidParameterException("缺少必需参数 --$key");
// parsePrincipalArray() 中
throw new InvalidPrincipalException("--principal 必须为逗号分隔的数字列表");
// run() 中已有的 catch 块即可捕获并返回 1
```

---

### #11 末尾参数无值时静默跳过

- **位置**：L101–122
- **代码**：`$next = $i + 1 < count($argv) ? $argv[$i + 1] : null;`
- **描述**：若 `--principal` 是最后一个参数且无值，`$next === null`，整个 `elseif` 被跳过。用户看到的错误是"缺少必需参数 --principal"，但实际 `--principal` 已传入只是没值，提示信息不准确。

**修复建议**：
```php
} elseif ($arg === '--principal' && $next === null) {
    $this->error('--principal 缺少值');
    $this->printUsage();
    exit(1);
}
```

---

### #12 非法参数静默转为 0

- **位置**：L107, L109, L111, L113, L142
- **代码**：`(int) $next`、`(float) $next`
- **描述**：`--money abc` → `0`，`--rate xyz` → `0.0`，`--nper bar` → `0`。非法输入静默转为 0 并参与计算，产生错误的金融结果。

**修复建议**：
```php
if (!is_numeric($next)) {
    $this->error("--money 必须为数字");
    exit(1);
}
$opts['money'] = (int) $next;
```

---

## 四、其他 Minor 问题（4 项）

### #13 松散比较 `==` 而非 `===`

- **位置**：`EqualLimitAbstract` L35, L37, L43, L59, L64
- **描述**：`if ($currentNper == 1)`、`elseif ($currentNper == $nper)` 等使用 `==`。当前所有参数都是类型声明的 `int`，风险较低，但建议统一用 `===` 防御性编程。

### #14 异常路径无 printUsage()

- **位置**：`RepaymentCalculator` L69–84 vs L154–173
- **描述**：校验失败路径（`exit(1)`）调用 `$this->error() + $this->printUsage()`，但异常捕获路径（`catch` 块）只调用 `$this->error()` 不输出帮助，UX 不一致。

### #15 无负值防护

- **位置**：`RepaymentCalculator` L106–117
- **描述**：`--money -100`、`--nper -5` 等负值通过 `(int)` 转换后合法传入计算逻辑。

### #16 残留 TODO 注释

- **位置**：`EqualLimitAbstract` L99
- **代码**：`// TODO: Implement actualInterest() method.`
- **描述**：TODO 未清理，实际代码已实现（虽然逻辑有误），TODO 具有误导性。

---

## 五、覆盖率概况

| 类 | 语句数 | 覆盖数 | 覆盖率 |
|---|---|---|---|
| `NormalRepayment` | 8 | 8 | **100%** |
| `BeforeInterestAbstract` | 5 | 5 | **100%** |
| `EqualLimitAbstract` | 26 | 26 | **100%** |
| `EqualPrincipalAbstract` | 15 | 15 | **100%** |
| `FinancingEqualPrincipalAbstract` | 21 | 21 | **100%** |
| `CheckParameterTrait` | 12 | 12 | **100%** |
| `CheckPrincipalTrait` | 6 | 6 | **100%** |
| `NperInterestTrait` | 1 | 1 | **100%** |
| `RepaymentDateTrait` | 2 | 2 | **100%** |
| `ResultTrait` | 15 | 15 | **100%** |
| `RepaymentCalculator` | 130 | 111 | **85.4%** |
| `DateTrait` | 12 | 6 | **50.0%** |
| **合计** | **253** | **228** | **90.1%** |

> 注：覆盖率数值不代表逻辑正确性。`EqualLimitAbstract` 的 `surplusInterest()` 和 `surplusPrincipal()` 虽覆盖率 100%，但逻辑本身是错误的（见 #3、#4）。

---

## 六、优先级建议

| 优先级 | 编号 | 问题 | 建议 |
|---|---|---|---|
| **P0** | #1 | 静态 `$principal` 并发数据覆盖 | 改为实例属性，立即修复 |
| **P0** | #3, #4 | `surplusInterest()` / `surplusPrincipal()` 逻辑错误 | 按注释正确逻辑重写 |
| **P1** | #2 | `for ($i<=$count)` 越界 | 改为 `$i<$count` |
| **P1** | #5 | `dateAddMonth` 用 30 天替代月 | 改用 `DateTime::modify()` |
| **P1** | #10 | `exit(1)` 绕过异常处理 | 改为抛异常，统一出口 |
| **P2** | #6 | 跨月月末处理 | 配合 #5 一并修复 |
| **P2** | #7, #8 | `verification()` 校验不严 | 加数组长度 + `preg_match` 检查 |
| **P2** | #11, #12 | CLI 参数校验 | 非法输入明确报错 |
| **P3** | #9, #13–16 | 负数静默、`==`、TODO 等 | 随其他改动一并处理 |
