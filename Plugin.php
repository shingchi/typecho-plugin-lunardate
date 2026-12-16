<?php

namespace TypechoPlugin\LunarDate;

use Typecho\Plugin\PluginInterface;
use Typecho\Widget\Helper\Form;
use Typecho\Widget\Helper\Form\Element\Radio;
use Widget\Archive;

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
        $archive = Archive::pluginHandle();

        // 注册 $this->lunar 属性
        $archive->___lunar = [
            __CLASS__,
            'getLunar'
        ];

        // 注册 $this->lunarDate() 方法
        $archive->callLunarDate = [
            __CLASS__,
            'lunarDate'
        ];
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
        $yearFormat = new Radio(
            'yearFormat',
            [
                'ganzhi' => '天干地支年',
                'chinese' => '汉字数字年',
                'none' => '不显示年份',
            ],
            'ganzhi',
            '年份格式',
            '选择农历日期中年份的显示方式。'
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

        $form->addInput($yearFormat);
        $form->addInput($showWeekday);
    }

    /**
     * 个人配置
     */
    public static function personalConfig(Form $form)
    {
    }

    /**
     * 获取当前文章的农历对象
     *
     * @param Archive $archive
     * @return Lunar
     */
    public static function getLunar($archive): Lunar
    {
        return new Lunar((int) $archive->created);
    }

    /**
     * 快捷输出农历日期
     *
     * 可用类型：
     * format、year、month、day、weekday
     *
     * @param Archive $archive
     * @param array $args
     */
    public static function lunarDate($archive, array $args = []): void
    {
        $lunar = $archive->lunar;
        $type = $args[0] ?? 'format';

        $result = match ($type) {
            'year' => $lunar->year(),
            'month' => $lunar->month(),
            'day' => $lunar->day(),
            'weekday' => $lunar->weekday(),
            default => $lunar->format(),
        };

        echo $result;
    }
}
