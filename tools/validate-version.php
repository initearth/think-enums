<?php

declare(strict_types=1);

function changelogAssertVersion(string $version): void
{
    if (preg_match('/\A\d+\.\d+\.\d+(?:-[0-9A-Za-z.-]+)?\z/', $version) !== 1) {
        throw new InvalidArgumentException(sprintf('无效版本号：%s', $version));
    }
}

if (PHP_SAPI === 'cli' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    $version = $argv[1] ?? '';
    try {
        changelogAssertVersion($version);
        echo $version . "\n";
    } catch (Throwable $error) {
        fwrite(STDERR, $error->getMessage() . "\n");
        exit(1);
    }
}
