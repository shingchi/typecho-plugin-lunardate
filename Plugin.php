<?php

namespace TypechoPlugin\LunarDate;

use Typecho\Plugin\PluginInterface;
use Typecho\Widget\Helper\Form;
use Typecho\Widget\Helper\Form\Element\Radio;
use Widget\Options;

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

/**
 * 农历日期
 *
 * @package LunarDate
 * @author shingchi
 * @version 1.0.0
 * @link https://github.com/shingchi/typecho-plugin-lunardate
 */
class Plugin implements PluginInterface
{
    /**
     * 启用插件
     */
    public static function activate()
    {
    }

    /**
     * 禁用插件
     */
    public static function deactivate()
    {
    }

    /**
     * 后台配置
     */
    public static function config(Form $form)
    {
        $showYear = new Radio(
            'showYear',
            [
                1  => '开启',
                0 => '关闭',
            ],
            1,
            '显示干支年',
            '是否在农历日期前显示干支年份，例如：丙午年。'
        );

        $showWeekday = new Radio(
            'showWeekday',
            [
                1  => '开启',
                0 => '关闭',
            ],
            0,
            '显示星期',
            '是否在农历日期前显示公历星期，例如：星期三。'
        );

        $form->addInput($showYear);
        $form->addInput($showWeekday);
    }

    /**
     * 个人配置
     */
    public static function personalConfig(Form $form)
    {
    }

    /**
     * 输出完整农历日期
     *
     * @param mixed $date Unix 时间戳、日期字符串或 DateTimeInterface
     */
    public static function format($date): string
    {
        $config = Options::alloc()->plugin('LunarDate');

        return DateFormatter::format(
            $date,
            (bool) $config['showYear'],
            (bool) $config['showWeekday']
        );
    }

    /**
     * 获取干支年
     *
     * 示例：丙午年
     */
    public static function year($date): string
    {
        return DateFormatter::year($date);
    }

    /**
     * 获取农历月份
     *
     * 示例：冬月、闰六月
     */
    public static function month($date): string
    {
        return DateFormatter::month($date);
    }

    /**
     * 获取农历日期
     *
     * 示例：初八、十五
     */
    public static function day($date): string
    {
        return DateFormatter::day($date);
    }

    /**
     * 判断是否为闰月
     */
    public static function isLeapMonth($date): bool
    {
        return DateFormatter::isLeapMonth($date);
    }

    /**
     * 获取星期
     *
     * 示例：星期三
     */
    public static function weekday($date): string
    {
        return DateFormatter::weekday($date);
    }
}
