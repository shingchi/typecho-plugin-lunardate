<?php

namespace TypechoPlugin\LunarDate;

class DateFormatter
{
    /**
     * 天干
     */
    private const HEAVENLY_STEMS = [
        '甲', '乙', '丙', '丁', '戊',
        '己', '庚', '辛', '壬', '癸',
    ];

    /**
     * 地支
     */
    private const EARTHLY_BRANCHES = [
        '子', '丑', '寅', '卯', '辰', '巳',
        '午', '未', '申', '酉', '戌', '亥',
    ];

    /**
     * 农历月份
     */
    private const MONTHS = [
        1  => '正月',
        2  => '二月',
        3  => '三月',
        4  => '四月',
        5  => '五月',
        6  => '六月',
        7  => '七月',
        8  => '八月',
        9  => '九月',
        10 => '十月',
        11 => '冬月',
        12 => '腊月',
    ];

    /**
     * 农历日期数字
     */
    private const NUMBERS = [
        '',
        '一', '二', '三', '四', '五',
        '六', '七', '八', '九', '十',
    ];

    /**
     * 格式化完整农历日期
     */
    public static function format(
        array $lunar,
        bool $showYear = true,
        bool $showWeekday = false
    ): string {
        $result = '';

        if ($showWeekday) {
            $result .= self::weekday($lunar) . ' ';
        }

        if ($showYear) {
            $result .= self::year($lunar);
        }

        $result .= self::month($lunar);
        $result .= self::day($lunar);

        return $result;
    }

    /**
     * 获取干支年
     */
    public static function year(array $lunar): string
    {
        return self::ganzhiYear((int) $lunar['year']) . '年';
    }

    /**
     * 获取月份
     */
    public static function month(array $lunar): string
    {
        return self::monthFromLunar($lunar);
    }

    /**
     * 获取日期
     */
    public static function day(array $lunar): string
    {
        return self::dayFromLunar((int) $lunar['day']);
    }

    /**
     * 获取星期
     */
    public static function weekday(array $lunar): string
    {
        return self::weekdayFromSolarDate($lunar);
    }

    /**
     * 判断闰月
     */
    public static function isLeapMonth(array $lunar): bool
    {
        return (bool) $lunar['isLeapMonth'];
    }

    /**
     * 干支年份
     */
    private static function ganzhiYear(int $year): string
    {
        $stem = ($year - 4) % 10;
        $branch = ($year - 4) % 12;

        return self::HEAVENLY_STEMS[$stem]
            . self::EARTHLY_BRANCHES[$branch];
    }

    /**
     * 农历月份名称
     */
    private static function monthFromLunar(array $lunar): string
    {
        $month = self::MONTHS[$lunar['month']] ?? '';

        if (!empty($lunar['isLeapMonth'])) {
            $month = '闰' . $month;
        }

        return $month;
    }

    /**
     * 农历日期名称
     */
    private static function dayFromLunar(int $day): string
    {
        if ($day < 1 || $day > 30) {
            throw new \InvalidArgumentException('无效的农历日期');
        }

        if ($day <= 10) {
            return '初' . self::NUMBERS[$day];
        }

        if ($day < 20) {
            return '十' . self::NUMBERS[$day - 10];
        }

        if ($day === 20) {
            return '二十';
        }

        if ($day < 30) {
            return '廿' . self::NUMBERS[$day - 20];
        }

        return '三十';
    }

    /**
     * 获取公历星期
     */
    private static function weekdayFromSolarDate(array $lunar): string
    {
        $utc = new \DateTimeZone('UTC');

        $solarDate = new \DateTimeImmutable(
            sprintf(
                '%04d-%02d-%02d',
                $lunar['solarYear'],
                $lunar['solarMonth'],
                $lunar['solarDay']
            ),
            $utc
        );

        $weekdays = [
            '星期日',
            '星期一',
            '星期二',
            '星期三',
            '星期四',
            '星期五',
            '星期六',
        ];

        return $weekdays[(int) $solarDate->format('w')];
    }
}
