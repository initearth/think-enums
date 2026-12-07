<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/tools/check-api-docs.php';

final class ApiDocsTest extends TestCase
{
    use TempRoot;

    public function testCurrentDocsAreInSync(): void
    {
        self::assertSame([], \collectApiDocErrors(dirname(__DIR__)));
    }

    public function testItDetectsMissingMethodDocumentation(): void
    {
        $root = self::createApiDocsRoot();

        try {
            self::replaceInApiDoc($root, 'enum-enhance.md', '`names(): array`', '`names`');
            $errors = \collectApiDocErrors($root);

            self::assertNotEmpty($errors);
            self::assertStringContainsString('EnumEnhance::names()', implode("\n", $errors));
        } finally {
            self::removeTempRoot($root);
        }
    }

    public function testItDetectsSignatureDrift(): void
    {
        $root = self::createApiDocsRoot();

        try {
            self::replaceInApiDoc($root, 'enum-enhance.md', '`hasName(string $name): bool`', '`hasName(string $label): bool`');
            $errors = \collectApiDocErrors($root);

            self::assertNotEmpty($errors);
            $message = implode("\n", $errors);
            self::assertStringContainsString('EnumEnhance::hasName()', $message);
            self::assertStringContainsString('hasName(string $label): bool', $message);
        } finally {
            self::removeTempRoot($root);
        }
    }

    public function testItDetectsDefaultValueDrift(): void
    {
        $root = self::createApiDocsRoot();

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
            self::removeTempRoot($root);
        }
    }

    public function testItRequiresSmallEnumCases(): void
    {
        $root = self::createApiDocsRoot();

        try {
            self::replaceInApiDoc($root, 'types.md', '| `KEEP` |', '| `KEEP_MODE` |');
            $message = implode("\n", \collectApiDocErrors($root));

            self::assertStringContainsString('DuplicatePolicy 的枚举成员 KEEP 未出现', $message);
        } finally {
            self::removeTempRoot($root);
        }
    }

    public function testItRejectsUnknownEnumCase(): void
    {
        $root = self::createApiDocsRoot();

        try {
            self::replaceInApiDoc($root, 'types.md', 'HttpStatusCode::NOT_FOUND', 'HttpStatusCode::NOT_A_REAL_CASE');
            $message = implode("\n", \collectApiDocErrors($root));

            self::assertStringContainsString('未知枚举成员 HttpStatusCode::NOT_A_REAL_CASE', $message);
        } finally {
            self::removeTempRoot($root);
        }
    }

    private static function createApiDocsRoot(): string
    {
        $root = self::tempRoot('api-docs', 'docs/api');
        foreach (['index.md', 'enum-enhance.md', 'enum-i18n.md', 'types.md'] as $name) {
            copy(dirname(__DIR__) . '/docs/api/' . $name, $root . '/docs/api/' . $name);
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
}
