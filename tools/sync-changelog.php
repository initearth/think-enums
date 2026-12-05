<?php

declare(strict_types=1);

function changelogReadRoot(string $root): string
{
    $path = rtrim($root, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'CHANGELOG.md';
    $content = is_file($path) ? file_get_contents($path) : false;
    if ($content === false) {
        throw new RuntimeException(sprintf('无法读取 %s', $path));
    }

    return $content;
}

function changelogDocsContent(string $root): string
{
    $content = changelogReadRoot($root);
    $body = (string) preg_replace('/\A#\s+Changelog\s*\R+/', '', $content);

    return implode("\n", [
        '---',
        'title: 版本说明',
        'description: think-enums 各版本的变更记录与升级提示。',
        '---',
        '',
        '# 版本说明',
        '',
        '> 内容来自仓库根目录 [CHANGELOG.md](https://github.com/initearth/think-enums/blob/main/CHANGELOG.md)，请勿直接编辑本页。',
        '',
        rtrim(ltrim($body)),
        '',
    ]);
}

function changelogSyncDocs(string $root): void
{
    $path = rtrim($root, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'docs' . DIRECTORY_SEPARATOR . 'changelog.md';
    if (file_put_contents($path, changelogDocsContent($root)) === false) {
        throw new RuntimeException(sprintf('无法写入 %s', $path));
    }
}

function changelogDocsInSync(string $root): bool
{
    $path = rtrim($root, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'docs' . DIRECTORY_SEPARATOR . 'changelog.md';
    $content = is_file($path) ? file_get_contents($path) : false;

    return $content === changelogDocsContent($root);
}

if (PHP_SAPI === 'cli' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    $root = dirname(__DIR__);
    if (in_array('--check', $argv ?? [], true)) {
        if (!changelogDocsInSync($root)) {
            fwrite(STDERR, "docs/changelog.md 与 CHANGELOG.md 不同步，请运行 composer changelog:sync。\n");
            exit(1);
        }
        echo "Docs changelog is in sync.\n";

        return;
    }

    changelogSyncDocs($root);
    echo "Docs changelog synced.\n";
}
