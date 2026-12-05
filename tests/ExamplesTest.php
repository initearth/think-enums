<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use Initearth\ThinkEnums\i18n\EnumI18n;
use PHPUnit\Framework\TestCase;
use think\App;
use think\Lang;

final class ExamplesTest extends TestCase
{
    private const EXECUTABLE = [
        'UserType.php',
        'QueueJob.php',
    ];

    /**
     * 语言文件由 EnumI18n 按语言集加载，键为相对路径，值为烟测期望文案。
     *
     * @var array<string, string>
     */
    private const LANGUAGE_FIXTURES = [
        'lang/zh-cn/enums.php' => '管理员',
        'lang/en/enums.php' => 'Administrator',
    ];

    /**
     * 这些示例依赖完整 ThinkPHP 应用或服务发现上下文，只做语法与存在性检查。
     */
    private const SKIPPED_EXECUTION = [
        'LabelService.php' => '依赖服务发现后的 EnumLabel 静态门面',
        'CustomEnumService.php' => '依赖 ThinkPHP 应用容器与服务注册',
        'controller/UserController.php' => '依赖 HTTP 请求与 json() 响应上下文',
        'route/app.php' => '依赖路由注册上下文',
    ];

    public function testAllExamplePhpFilesHaveValidSyntax(): void
    {
        foreach (self::exampleFiles() as $file) {
            $output = [];
            $status = 0;
            exec(sprintf('%s -l %s 2>&1', escapeshellarg(PHP_BINARY), escapeshellarg($file)), $output, $status);

            self::assertSame(0, $status, implode("\n", $output));
        }
    }

    public function testExampleClassificationCoversEveryPhpFile(): void
    {
        $root = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'examples';
        $actual = [];

        foreach (self::exampleFiles() as $file) {
            $relative = str_replace(DIRECTORY_SEPARATOR, '/', substr($file, strlen($root) + 1));
            $actual[] = $relative;
        }

        $classified = [];
        foreach (self::EXECUTABLE as $relative) {
            $classified[$relative] = 'executable';
        }
        foreach (self::LANGUAGE_FIXTURES as $relative => $expected) {
            $classified[$relative] = 'language';
        }
        foreach (self::SKIPPED_EXECUTION as $relative => $reason) {
            $classified[$relative] = 'skipped';
        }

        $expectedCount = count(self::EXECUTABLE) + count(self::LANGUAGE_FIXTURES) + count(self::SKIPPED_EXECUTION);
        self::assertCount($expectedCount, $classified, '示例分类中存在重复文件');

        sort($actual, SORT_STRING);
        ksort($classified, SORT_STRING);
        self::assertSame(array_keys($classified), $actual, '示例 PHP 文件必须全部显式归类');
    }

    public function testSkippedExamplesExistAndHaveReasons(): void
    {
        $root = dirname(__DIR__);

        foreach (self::SKIPPED_EXECUTION as $relative => $reason) {
            self::assertFileExists($root . '/examples/' . $relative);
            self::assertNotSame('', trim($reason), $relative . ' 缺少跳过理由');
        }
    }

    public function testRunnableExamplesExecute(): void
    {
        $root = dirname(__DIR__);
        foreach (self::EXECUTABLE as $relative) {
            require_once $root . '/examples/' . $relative;
        }

        $app = new App($root);
        $lang = new Lang($app);
        $i18n = new EnumI18n($lang, $root . '/examples/lang');

        $enumClass = 'app\\enum\\UserType';
        self::assertTrue(enum_exists($enumClass));
        $case = $enumClass::cases()[0] ?? null;
        self::assertNotNull($case);
        self::assertTrue(is_object($case));
        $labelMethod = new \ReflectionMethod($case, 'label');

        foreach (self::LANGUAGE_FIXTURES as $relative => $expected) {
            $langSet = explode('/', $relative)[1] ?? null;
            self::assertIsString($langSet, $relative . ' 无法识别语言集');

            $lang->setLangSet($langSet);
            $i18n->clear();
            self::assertSame($expected, $labelMethod->invoke($case, $i18n), $relative);
        }

        $jobClass = 'app\\job\\QueueJob';
        self::assertTrue(class_exists($jobClass));
        $job = new $jobClass($i18n);
        self::assertNull($job->handle());
    }

    /**
     * @return list<string>
     */
    private static function exampleFiles(): array
    {
        $root = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'examples';
        $files = [];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if ($file->isFile() && $file->getExtension() === 'php') {
                $files[] = $file->getPathname();
            }
        }

        sort($files, SORT_STRING);

        return $files;
    }
}
