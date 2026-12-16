<?php

namespace TypechoPlugin\LunarDate;

use Typecho\Date;

/**
 * 时区处理
 *
 * 通过 Typecho\Date 获取网站时区下的公历日期，
 * 确保农历转换使用的日期与 Typecho 显示的日期一致。
 *
 * @package LunarDate
 */
class Timezone
{
    /**
     * 将 Unix 时间戳转换为网站时区下的日期部分。
     *
     * @param int $timestamp Unix 时间戳
     *
     * @return array{
     *     year: int,
     *     month: int,
     *     day: int
     * }
     *
     * @throws \InvalidArgumentException 时间戳无效时抛出
     */
    public static function toDateParts(int $timestamp): array
    {
        if ($timestamp <= 0) {
            throw new \InvalidArgumentException(
                '日期时间戳必须大于 0'
            );
        }

        $date = new Date($timestamp);

        return [
            'year'  => (int) $date->year,
            'month' => (int) $date->month,
            'day'   => (int) $date->day,
        ];
    }
}
