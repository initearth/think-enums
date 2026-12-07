<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/tools/check-doc-php.php';

final class DocPhpTest extends TestCase
{
    use TempRoot;

    public function testCurrentDocsAreValid(): void
    {
        self::assertSame([], \collectDocPhpErrors(dirname(__DIR__)));
    }

    public function testItDetectsInvalidSnippet(): void
    {
        $root = self::tempRoot('doc-php', 'docs');
        self::writeTempFile($root . '/docs/bad.md', "# Bad\n\n```php\npublic function broken(\n{\n}\n```\n");

        try {
            $errors = \collectDocPhpErrors($root);

            self::assertNotEmpty($errors);
            self::assertStringContainsString('docs/bad.md:4', implode("\n", $errors));
        } finally {
            self::removeTempRoot($root);
        }
    }

    public function testItHonoursNoLintMarker(): void
    {
        $root = self::tempRoot('doc-php', 'docs');
        self::writeTempFile($root . '/docs/skipped.md', "# Skipped\n\n<!-- no-lint -->\n```php\npublic function broken(\n```\n");

        try {
            self::assertSame([], \collectDocPhpErrors($root));
        } finally {
            self::removeTempRoot($root);
        }
    }
}
