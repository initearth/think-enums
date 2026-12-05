<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/tools/release-changelog.php';

final class ChangelogTest extends TestCase
{
    public function testPromotesUnreleasedAndSyncsDocs(): void
    {
        $root = self::createRoot(<<<'MD'
# Changelog

## [Unreleased]

### Added

- Item A

## [1.0.0] - 2026-12-04

### Added

- Initial

[Unreleased]: https://github.com/initearth/think-enums/compare/v1.0.0...HEAD
[1.0.0]: https://github.com/initearth/think-enums/releases/tag/v1.0.0
MD);

        try {
            \changelogPromoteUnreleased($root, '1.1.0', '2026-12-05');

            $changelog = file_get_contents($root . DIRECTORY_SEPARATOR . 'CHANGELOG.md');
            self::assertNotFalse($changelog);
            self::assertStringContainsString("## [Unreleased]\n\n## [1.1.0] - 2026-12-05", $changelog);
            self::assertStringContainsString('- Item A', $changelog);
            self::assertStringContainsString('compare/v1.1.0...HEAD', $changelog);
            self::assertTrue(\changelogDocsInSync($root));
        } finally {
            self::removeRoot($root);
        }
    }

    public function testRejectsEmptyUnreleased(): void
    {
        $root = self::createRoot(<<<'MD'
# Changelog

## [Unreleased]

## [1.0.0] - 2026-12-04

### Added

- Initial
MD);

        try {
            $this->expectException(\RuntimeException::class);
            $this->expectExceptionMessage('Unreleased 段落为空');
            \changelogPromoteUnreleased($root, '1.1.0', '2026-12-05');
        } finally {
            self::removeRoot($root);
        }
    }

    public function testRejectsInvalidVersion(): void
    {
        $root = self::createRoot(<<<'MD'
# Changelog

## [Unreleased]

### Added

- Item A
MD);

        try {
            $this->expectException(\InvalidArgumentException::class);
            \changelogPromoteUnreleased($root, 'next', '2026-12-05');
        } finally {
            self::removeRoot($root);
        }
    }

    public function testRejectsAlreadyReleasedVersion(): void
    {
        $root = self::createRoot(<<<'MD'
# Changelog

## [Unreleased]

### Added

- Item A

## [1.1.0] - 2026-12-05

### Added

- Previous release
MD);

        try {
            $this->expectException(\RuntimeException::class);
            $this->expectExceptionMessage('已包含版本 1.1.0');
            \changelogPromoteUnreleased($root, '1.1.0', '2026-12-06');
        } finally {
            self::removeRoot($root);
        }
    }

    public function testSharedVersionValidatorAllowsPrerelease(): void
    {
        \changelogAssertVersion('1.2.3-beta.1');

        $this->expectException(\InvalidArgumentException::class);
        \changelogAssertVersion('next');
    }

    private static function createRoot(string $changelog): string
    {
        $root = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'think-enums-changelog-' . bin2hex(random_bytes(6));
        mkdir($root . DIRECTORY_SEPARATOR . 'docs', 0777, true);
        file_put_contents($root . DIRECTORY_SEPARATOR . 'CHANGELOG.md', $changelog);

        return $root;
    }

    private static function removeRoot(string $root): void
    {
        $docs = $root . DIRECTORY_SEPARATOR . 'docs';
        foreach (glob($docs . DIRECTORY_SEPARATOR . '*') ?: [] as $file) {
            unlink($file);
        }
        rmdir($docs);
        unlink($root . DIRECTORY_SEPARATOR . 'CHANGELOG.md');
        rmdir($root);
    }
}
