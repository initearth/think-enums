<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/tools/check-public-api.php';

final class PublicApiTest extends TestCase
{
    use TempRoot;

    public function testCurrentTablesAreInSync(): void
    {
        self::assertSame([], \publicApiCollectErrors(dirname(__DIR__)));
    }

    public function testItDetectsReadmeDrift(): void
    {
        $root = self::createPublicApiRoot();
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
            self::removeTempRoot($root);
        }
    }

    public function testItDetectsApiIndexDrift(): void
    {
        $root = self::createPublicApiRoot();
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
            self::removeTempRoot($root);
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

    private static function createPublicApiRoot(): string
    {
        $root = self::tempRoot('public-api', 'docs/api');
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
}
