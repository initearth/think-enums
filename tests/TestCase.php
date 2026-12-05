<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use Initearth\ThinkEnums\i18n\EnumI18n;
use PHPUnit\Framework\TestCase as BaseTestCase;
use think\Container;
use think\Lang;

/**
 * 测试基类：提供测试引导阶段注册的 ThinkPHP 语言实例与 EnumI18n 构造入口。
 *
 * 纯单元测试可直接继承本类，无需重复从容器获取 Lang。
 */
abstract class TestCase extends BaseTestCase
{
    /**
     * 从容器获取 bootstrap.php 注册的语言实例。
     */
    protected function lang(): Lang
    {
        /** @var Lang $lang */
        $lang = Container::getInstance()->make('lang');

        return $lang;
    }

    /**
     * 基于 tests/lang 语言夹具构造 EnumI18n。
     */
    protected function i18n(): EnumI18n
    {
        return new EnumI18n($this->lang(), __DIR__ . '/lang');
    }
}
