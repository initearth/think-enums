<?php

declare(strict_types=1);

require_once __DIR__ . '/sync-changelog.php';

function changelogPromoteUnreleased(string $root, string $version, string $date): void
{
    if (preg_match('/\A\d+\.\d+\.\d+(?:-[0-9A-Za-z.-]+)?\z/', $version) !== 1) {
        throw new InvalidArgumentException(sprintf('无效版本号：%s', $version));
    }
    if (preg_match('/\A\d{4}-\d{2}-\d{2}\z/', $date) !== 1) {
        throw new InvalidArgumentException(sprintf('无效日期：%s', $date));
    }

    $changelog = changelogReadRoot($root);
    if (preg_match('/^## \[' . preg_quote($version, '/') . '\]/m', $changelog) === 1) {
        throw new RuntimeException(sprintf('CHANGELOG.md 已包含版本 %s', $version));
    }

    $pattern = '/(## \[Unreleased\]\R+)(.*?)(\R+## \[|\z)/s';
    $updated = preg_replace_callback(
        $pattern,
        static function (array $matches) use ($version, $date): string {
            $entries = trim($matches[2]);
            if ($entries === '' || str_starts_with($entries, '## [')) {
                throw new RuntimeException('Unreleased 段落为空，无法发布');
            }

            return "## [Unreleased]\n\n## [{$version}] - {$date}\n\n{$entries}" . $matches[3];
        },
        $changelog,
        1
    );
    if ($updated === null) {
        throw new RuntimeException('无法更新 CHANGELOG.md');
    }
    if ($updated === $changelog) {
        throw new RuntimeException('未找到 Unreleased 段落');
    }

    $updated = (string) preg_replace(
        '/^\[Unreleased\]: .*$/m',
        "[Unreleased]: https://github.com/initearth/think-enums/compare/v{$version}...HEAD",
        $updated
    );
    $link = "[{$version}]: https://github.com/initearth/think-enums/releases/tag/v{$version}";
    if (!str_contains($updated, $link)) {
        $updated = rtrim($updated) . "\n" . $link . "\n";
    }

    $path = rtrim($root, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'CHANGELOG.md';
    if (file_put_contents($path, $updated) === false) {
        throw new RuntimeException(sprintf('无法写入 %s', $path));
    }

    changelogSyncDocs($root);
}

if (PHP_SAPI === 'cli' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    $version = $argv[1] ?? '';
    $date = $argv[2] ?? date('Y-m-d');

    try {
        changelogPromoteUnreleased(dirname(__DIR__), $version, $date);
    } catch (Throwable $error) {
        fwrite(STDERR, $error->getMessage() . "\n");
        exit(1);
    }

    echo "Changelog released as v{$version}.\n";
}
