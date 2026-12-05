<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/tools/check-doc-php.php';

final class DocPhpTest extends TestCase
{
    public function testCurrentDocsAreValid(): void
    {
        self::assertSame([], \collectDocPhpErrors(dirname(__DIR__)));
    }

    public function testItDetectsInvalidSnippet(): void
    {
        $root = self::createRoot();
        self::write($root . '/docs/bad.md', "# Bad\n\n```php\npublic function broken(\n{\n}\n```\n");

        try {
            $errors = \collectDocPhpErrors($root);

            self::assertNotEmpty($errors);
            self::assertStringContainsString('docs/bad.md:4', implode("\n", $errors));
        } finally {
            self::remove($root);
        }
    }

    public function testItHonoursNoLintMarker(): void
    {
        $root = self::createRoot();
        self::write($root . '/docs/skipped.md', "# Skipped\n\n<!-- no-lint -->\n```php\npublic function broken(\n```\n");

        try {
            self::assertSame([], \collectDocPhpErrors($root));
        } finally {
            self::remove($root);
        }
    }

    private static function createRoot(): string
    {
        $root = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'think-enums-doc-php-' . bin2hex(random_bytes(6));
        mkdir($root . DIRECTORY_SEPARATOR . 'docs', 0777, true);

        return $root;
    }

    private static function write(string $path, string $content): void
    {
        file_put_contents($path, $content);
    }

    private static function remove(string $root): void
    {
        if (!is_dir($root)) {
            return;
        }

        $items = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($items as $item) {
            if ($item->isDir()) {
                rmdir($item->getPathname());

                continue;
            }

            unlink($item->getPathname());
        }

        rmdir($root);
    }
}
