<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/tools/check-api-docs.php';

final class ApiDocsTest extends TestCase
{
    public function testCurrentDocsAreInSync(): void
    {
        self::assertSame([], \collectApiDocErrors(dirname(__DIR__)));
    }

    public function testItDetectsMissingMethodDocumentation(): void
    {
        $root = self::createDocsRoot();

        try {
            self::replaceInApiDoc($root, 'enum-enhance.md', '`names(): array`', '`names`');
            $errors = \collectApiDocErrors($root);

            self::assertNotEmpty($errors);
            self::assertStringContainsString('EnumEnhance::names()', implode("\n", $errors));
        } finally {
            self::removeRoot($root);
        }
    }

    public function testItDetectsSignatureDrift(): void
    {
        $root = self::createDocsRoot();

        try {
            self::replaceInApiDoc($root, 'enum-enhance.md', '`hasName(string $name): bool`', '`hasName(string $label): bool`');
            $errors = \collectApiDocErrors($root);

            self::assertNotEmpty($errors);
            $message = implode("\n", $errors);
            self::assertStringContainsString('EnumEnhance::hasName()', $message);
            self::assertStringContainsString('hasName(string $label): bool', $message);
        } finally {
            self::removeRoot($root);
        }
    }

    public function testItDetectsDefaultValueDrift(): void
    {
        $root = self::createDocsRoot();

        try {
            self::replaceInApiDoc(
                $root,
                'enum-enhance.md',
                'map(DuplicatePolicy $policy = DuplicatePolicy::SKIP)',
                'map(DuplicatePolicy $policy = DuplicatePolicy::KEEP)'
            );
            $message = implode("\n", \collectApiDocErrors($root));

            self::assertStringContainsString('默认值漂移', $message);
            self::assertStringContainsString('EnumEnhance::map()', $message);
        } finally {
            self::removeRoot($root);
        }
    }

    public function testItRequiresSmallEnumCases(): void
    {
        $root = self::createDocsRoot();

        try {
            self::replaceInApiDoc($root, 'types.md', '| `KEEP` |', '| `KEEP_MODE` |');
            $message = implode("\n", \collectApiDocErrors($root));

            self::assertStringContainsString('DuplicatePolicy 的枚举成员 KEEP 未出现', $message);
        } finally {
            self::removeRoot($root);
        }
    }

    public function testItRejectsUnknownEnumCase(): void
    {
        $root = self::createDocsRoot();

        try {
            self::replaceInApiDoc($root, 'types.md', 'HttpStatusCode::NOT_FOUND', 'HttpStatusCode::NOT_A_REAL_CASE');
            $message = implode("\n", \collectApiDocErrors($root));

            self::assertStringContainsString('未知枚举成员 HttpStatusCode::NOT_A_REAL_CASE', $message);
        } finally {
            self::removeRoot($root);
        }
    }

    private static function createDocsRoot(): string
    {
        $root = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'think-enums-api-' . bin2hex(random_bytes(6));
        $apiDir = $root . DIRECTORY_SEPARATOR . 'docs' . DIRECTORY_SEPARATOR . 'api';
        mkdir($apiDir, 0777, true);

        foreach (['index.md', 'enum-enhance.md', 'enum-i18n.md', 'types.md'] as $name) {
            copy(dirname(__DIR__) . '/docs/api/' . $name, $apiDir . DIRECTORY_SEPARATOR . $name);
        }

        return $root;
    }

    private static function replaceInApiDoc(string $root, string $name, string $search, string $replace): void
    {
        $path = $root . DIRECTORY_SEPARATOR . 'docs' . DIRECTORY_SEPARATOR . 'api' . DIRECTORY_SEPARATOR . $name;
        $content = file_get_contents($path);
        self::assertNotFalse($content);
        self::assertStringContainsString($search, $content);
        file_put_contents($path, str_replace($search, $replace, $content));
    }

    private static function removeRoot(string $root): void
    {
        $apiDir = $root . DIRECTORY_SEPARATOR . 'docs' . DIRECTORY_SEPARATOR . 'api';
        foreach (glob($apiDir . DIRECTORY_SEPARATOR . '*') ?: [] as $file) {
            unlink($file);
        }
        rmdir($apiDir);
        rmdir(dirname($apiDir));
        rmdir($root);
    }
}
