# LunarDate

**Typecho 农历日期插件**

LunarDate 是一款适用于 Typecho 的农历日期插件，使用 PHP 实现公历与农历日期转换，无需联网请求、无需 Composer，也不依赖 PHP Intl 扩展。

插件支持农历年月日、干支年、闰月识别和星期显示，并使用 Typecho 自身的时间处理机制获取网站时区下的公历日期。

## 功能特性

- 公历日期转换为农历日期。
- 支持农历年份、月份和日期独立输出。
- 支持干支年份，例如：丙午年。
- 自动识别闰月，并在月份前添加「闰」字，例如：闰六月。
- 支持显示公历星期。
- 遵循 Typecho 网站时区。
- 离线运行，无需调用第三方 API。
- 无需安装额外 PHP 扩展。

## 目录结构

```text
LunarDate/
├── Plugin.php          # 插件入口、配置及对外 API
├── LunarCalendar.php   # 农历日期转换核心
├── DateFormatter.php   # 农历日期格式化
├── Timezone.php        # Typecho 网站时区处理
└── README.md           # 插件说明
```

## 安装方法

1. 将 `LunarDate` 文件夹上传至 Typecho 的插件目录：

   ```text
   /usr/plugins/LunarDate/
   ```

2. 登录 Typecho 后台，进入「控制台 → 插件」。

3. 找到 LunarDate，点击启用。

4. 根据需要配置农历日期显示选项。

## 配置选项

插件提供两个显示选项：

| 配置项 | 默认值 | 说明 |
| --- | --- | --- |
| 显示干支年 | 开启 | 是否显示干支年份 |
| 显示星期 | 关闭 | 是否显示公历星期 |

### 输出示例

以下示例以农历丙午年冬月初八为例：

| 干支年 | 星期 | 输出结果 |
| --- | --- | --- |
| 关闭 | 关闭 | 冬月初八 |
| 开启 | 关闭 | 丙午年冬月初八 |
| 关闭 | 开启 | 星期三 冬月初八 |
| 开启 | 开启 | 星期三 丙午年冬月初八 |

## 主题调用

插件提供静态 API，主题可以根据需要调用不同的方法。

所有方法均接收 Unix 时间戳，通常直接传入 Typecho 文章的 `$this->created`。

### 1. 输出完整农历日期

```php
<?php echo \TypechoPlugin\LunarDate\Plugin::format($this->created); ?>
```

输出内容根据后台配置决定。

### 2. 输出农历年份

```php
<?php echo \TypechoPlugin\LunarDate\Plugin::year($this->created); ?>
```

输出示例：

```text
丙午年
```

返回完整干支年份，不受后台显示干支年选项影响。

### 3. 输出农历月份

```php
<?php echo \TypechoPlugin\LunarDate\Plugin::month($this->created); ?>
```

输出示例：

```text
冬月
```

闰月会自动添加「闰」字，例如：

```text
闰六月
```

### 4. 输出农历日期

```php
<?php echo \TypechoPlugin\LunarDate\Plugin::day($this->created); ?>
```

输出示例：

```text
初八
```

### 5. 判断是否为闰月

```php
<?php if (\TypechoPlugin\LunarDate\Plugin::isLeapMonth($this->created)): ?>
    闰月
<?php endif; ?>
```

返回布尔值：

- `true`：当前日期属于闰月。
- `false`：当前日期不属于闰月。

### 6. 输出公历星期

```php
<?php echo \TypechoPlugin\LunarDate\Plugin::weekday($this->created); ?>
```

输出示例：

```text
星期三
```

此方法始终返回公历星期，不受后台显示星期选项影响。

## 农历数据范围

插件内置农历历表，支持公历年份：

```text
1891—2100 年
```

由于历表从 1891 年开始，1891 年农历新年之前的日期属于 1890 农历年，而历表不包含 1890 年，因此这部分日期无法转换。

超出支持范围的日期会抛出相应异常，不会静默返回错误的农历日期。

## 注意事项

- 传入的日期参数应为有效的正整数 Unix 时间戳。
- 不需要手动设置服务器时区。
- 不需要联网即可完成日期转换。
- `format()` 会读取插件后台配置，其他独立 API 不受显示配置影响。

## 许可证

本项目采用 [MIT License](https://github.com/shingchi/Typecho-Plugin-Moments/blob/main/LICENSE) 开源协议。
