<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/tools/release-changelog.php';

final class ChangelogTest extends TestCase
{
    use TempRoot;

    public function testPromotesUnreleasedAndSyncsDocs(): void
    {
        $root = self::createChangelogRoot(<<<'MD'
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
            self::removeTempRoot($root);
        }
    }

    public function testRejectsEmptyUnreleased(): void
    {
        $root = self::createChangelogRoot(<<<'MD'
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
            self::removeTempRoot($root);
        }
    }

    public function testRejectsInvalidVersion(): void
    {
        $root = self::createChangelogRoot(<<<'MD'
# Changelog

## [Unreleased]

### Added

- Item A
MD);

        try {
            $this->expectException(\InvalidArgumentException::class);
            \changelogPromoteUnreleased($root, 'next', '2026-12-05');
        } finally {
            self::removeTempRoot($root);
        }
    }

    public function testRejectsAlreadyReleasedVersion(): void
    {
        $root = self::createChangelogRoot(<<<'MD'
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
            self::removeTempRoot($root);
        }
    }

    public function testSharedVersionValidatorAllowsPrerelease(): void
    {
        \changelogAssertVersion('1.2.3-beta.1');

        $this->expectException(\InvalidArgumentException::class);
        \changelogAssertVersion('next');
    }

    private static function createChangelogRoot(string $changelog): string
    {
        $root = self::tempRoot('changelog', 'docs');
        self::writeTempFile($root . DIRECTORY_SEPARATOR . 'CHANGELOG.md', $changelog);

        return $root;
    }
}
