<?php

namespace TypechoPlugin\LunarDate;

use Widget\Options;

/**
 * 农历日期对象
 *
 * 对应当前文章的创建时间。
 */
class Lunar
{
    /**
     * 农历转换结果
     *
     * @var array
     */
    private array $data;

    /**
     * 构造农历对象
     *
     * @param int $timestamp Unix 时间戳
     */
    public function __construct(int $timestamp)
    {
        $this->data = LunarCalendar::convert($timestamp);
    }

    /**
     * 获取完整农历日期
     *
     * @return string
     */
    public function format(): string
    {
        $config = \Widget\Options::alloc()->plugin('LunarDate');

        return DateFormatter::format(
            $this->data,
            (bool) ($config['showYear'] ?? true),
            (bool) ($config['showWeekday'] ?? false)
        );
    }

    /**
     * 获取干支年
     *
     * @return string
     */
    public function year(): string
    {
        return DateFormatter::year($this->data);
    }

    /**
     * 获取农历月份
     *
     * 闰月自动带上「闰」字。
     *
     * @return string
     */
    public function month(): string
    {
        return DateFormatter::month($this->data);
    }

    /**
     * 获取农历日期
     *
     * @return string
     */
    public function day(): string
    {
        return DateFormatter::day($this->data);
    }

    /**
     * 获取公历星期
     *
     * @return string
     */
    public function weekday(): string
    {
        return DateFormatter::weekday($this->data);
    }

    /**
     * 判断是否为闰月
     *
     * @return bool
     */
    public function isLeapMonth(): bool
    {
        return (bool) $this->data['isLeapMonth'];
    }
}
