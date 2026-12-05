<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/tools/check-public-api.php';

final class PublicApiTest extends TestCase
{
    public function testCurrentTablesAreInSync(): void
    {
        self::assertSame([], \publicApiCollectErrors(dirname(__DIR__)));
    }

    public function testItDetectsReadmeDrift(): void
    {
        $root = self::createRoot();
        try {
            self::replaceInFile(
                $root . '/README.md',
                '`Initearth\\ThinkEnums\\support\\EnumEnhance`',
                '`Initearth\\ThinkEnums\\support\\MissingEnhance`'
            );
            $message = implode("\n", \publicApiCollectErrors($root));

            self::assertStringContainsString('README.md', $message);
            self::assertStringContainsString('不一致', $message);
        } finally {
            self::removeRoot($root);
        }
    }

    public function testItDetectsApiIndexDrift(): void
    {
        $root = self::createRoot();
        try {
            self::replaceInFile(
                $root . '/docs/api/index.md',
                '可选类型契约',
                '已删除的契约'
            );
            $message = implode("\n", \publicApiCollectErrors($root));

            self::assertStringContainsString('docs/api/index.md', $message);
            self::assertStringContainsString('不一致', $message);
        } finally {
            self::removeRoot($root);
        }
    }

    public function testItDetectsMissingPublicType(): void
    {
        $types = \publicApiTypes();
        $types[] = [
            'class' => \Initearth\ThinkEnums\support\EnumEnhance::class,
            'doc' => 'docs/api/missing.md',
            'summary' => '缺失文档',
            'link' => '',
        ];

        $message = implode("\n", \publicApiCollectErrors(dirname(__DIR__), false, $types));

        self::assertStringContainsString('文档不存在：docs/api/missing.md', $message);
    }

    private static function createRoot(): string
    {
        $root = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'think-enums-public-api-' . bin2hex(random_bytes(6));
        mkdir($root . '/docs/api', 0777, true);
        copy(dirname(__DIR__) . '/README.md', $root . '/README.md');
        foreach (glob(dirname(__DIR__) . '/docs/api/*.md') ?: [] as $file) {
            copy($file, $root . '/docs/api/' . basename($file));
        }

        return $root;
    }

    private static function replaceInFile(string $path, string $search, string $replace): void
    {
        $content = file_get_contents($path);
        self::assertIsString($content);
        self::assertStringContainsString($search, $content);
        file_put_contents($path, str_replace($search, $replace, $content));
    }

    private static function removeRoot(string $root): void
    {
        if (!is_dir($root)) {
            return;
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($iterator as $file) {
            if ($file->isDir()) {
                rmdir($file->getPathname());
            } else {
                unlink($file->getPathname());
            }
        }

        rmdir($root);
    }
}
