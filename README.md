# LunarDate

**Typecho 农历日期插件**

LunarDate 是一个适用于 Typecho 1.3.0 的农历日期插件，可以将文章发布时间转换为中国农历日期，并支持干支年、闰月、农历月份、农历日期和星期显示。

插件采用内置农历历表，无需联网请求外部 API。

## 功能特性

- 公历日期转换为农历日期。
- 支持干支年份，例如：丙午年。
- 支持农历月份，例如：正月、冬月、腊月。
- 自动识别闰月，例如：闰五月。
- 支持农历日期，例如：初一、十五、廿三。
- 支持公历星期显示。
- 使用 Typecho 网站时区处理文章发布时间。
- 内置农历历表，不依赖第三方在线接口。

## 目录结构

```text
LunarDate/
├── Plugin.php          # 插件入口、配置
├── Lunar.php           # 农历对外 API
├── LunarCalendar.php   # 农历日期转换核心
├── DateFormatter.php   # 农历日期格式化
├── Timezone.php        # Typecho 网站时区处理
└── README.md           # 插件说明
```

## 安装

1. 将 `LunarDate` 文件夹上传到 Typecho 的 `usr/plugins/` 目录。
2. 登录 Typecho 后台。
3. 进入「控制台 → 插件」。
4. 找到 LunarDate 并启用。
5. 根据需要调整插件配置。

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

插件提供两种主题调用方式。

### 1. 快捷输出

直接在文章模板中调用：

```php
<?php $this->lunarDate(); ?>
```

默认输出完整农历日期。

也可以指定输出类型：

```php
<?php $this->lunarDate('year'); ?>
<?php $this->lunarDate('month'); ?>
<?php $this->lunarDate('day'); ?>
<?php $this->lunarDate('weekday'); ?>
```

| 调用方式 | 输出示例 |
|---|---|
| `$this->lunarDate()` | 丙午年正月初一 |
| `$this->lunarDate('year')` | 丙午年 |
| `$this->lunarDate('month')` | 正月 |
| `$this->lunarDate('day')` | 初一 |
| `$this->lunarDate('weekday')` | 星期三 |

完整日期是否显示干支年和星期，受插件设置控制。

快捷输出方法会直接输出内容，无需使用 `echo`。

### 2. Lunar 对象

如果需要更灵活地控制日期显示，可以使用 `$this->lunar` 对象。

```php
<?php echo $this->lunar->format(); ?>
<?php echo $this->lunar->year(); ?>
<?php echo $this->lunar->month(); ?>
<?php echo $this->lunar->day(); ?>
<?php echo $this->lunar->weekday(); ?>
```

| 方法 | 返回内容 |
|---|---|
| `format()` | 完整农历日期，遵循插件显示设置 |
| `year()` | 干支年份 |
| `month()` | 农历月份，自动包含闰月标识 |
| `day()` | 农历日期 |
| `weekday()` | 公历星期 |
| `isLeapMonth()` | 判断是否为闰月，返回布尔值 |

#### 判断闰月

```php
<?php if ($this->lunar->isLeapMonth()): ?>
    <span>闰月</span>
<?php endif; ?>
```

`month()` 已经自动包含闰字，例如 `闰五月`，通常不需要额外判断。

### 3. 自定义组合

可以组合对象方法，自行控制显示内容：

```php
<div class="lunar-date">
    <span><?php echo $this->lunar->year(); ?></span>
    <span><?php echo $this->lunar->month(); ?></span>
    <span><?php echo $this->lunar->day(); ?></span>
    <span><?php echo $this->lunar->weekday(); ?></span>
</div>
```

如果不需要干支年：

```php
<div class="lunar-date">
    <?php echo $this->lunar->month(); ?>
    <?php echo $this->lunar->day(); ?>
</div>
```

## 注意事项

1. 插件调用针对文章归档对象，建议在文章、归档等具有 `created` 属性的模板环境中使用。
2. `$this->lunarDate()` 是输出型方法，不需要 `echo`。
3. `$this->lunar` 是农历对象，调用其方法时需要使用 `echo` 输出。
4. `month()` 会自动输出闰月名称，不需要另外拼接「闰」字。
5. `isLeapMonth()` 仅用于判断闰月，返回 `true` 或 `false`。
6. 插件不负责输出时分秒，时间显示由主题自行处理。

## 许可证

本项目采用 [MIT License](https://github.com/shingchi/Typecho-Plugin-Moments/blob/main/LICENSE) 开源协议。
