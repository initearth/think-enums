<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use Initearth\ThinkEnums\i18n\EnumI18n;
use PHPUnit\Framework\TestCase;
use think\App;
use think\Lang;

final class ExamplesTest extends TestCase
{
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

    public function testRunnableExamplesExecute(): void
    {
        $root = dirname(__DIR__);
        foreach (array_keys(self::SKIPPED_EXECUTION) as $relative) {
            self::assertFileExists($root . '/examples/' . $relative);
        }

        require_once $root . '/examples/UserType.php';
        require_once $root . '/examples/QueueJob.php';

        $app = new App($root);
        $lang = new Lang($app);
        $lang->setLangSet('zh-cn');
        $i18n = new EnumI18n($lang, $root . '/examples/lang');

        $enumClass = 'app\\enum\\UserType';
        self::assertTrue(enum_exists($enumClass));
        $case = $enumClass::cases()[0] ?? null;
        self::assertNotNull($case);
        self::assertTrue(is_object($case));
        $labelMethod = new \ReflectionMethod($case, 'label');
        self::assertSame('管理员', $labelMethod->invoke($case, $i18n));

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
