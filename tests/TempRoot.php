<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;

/**
 * 工具自测用的独立临时目录。
 *
 * 所有目录统一落在系统临时目录的 think-enums-tool-tests 下，
 * 避免不同测试各自在临时目录根部创建散落前缀，也避免污染仓库。
 */
trait TempRoot
{
    private static function tempRoot(string $prefix, string $subdir = ''): string
    {
        $base = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'think-enums-tool-tests';
        if (!is_dir($base) && !mkdir($base, 0777, true) && !is_dir($base)) {
            throw new RuntimeException(sprintf('无法创建工具自测根目录：%s', $base));
        }

        $root = $base . DIRECTORY_SEPARATOR . $prefix . '-' . bin2hex(random_bytes(6));
        $target = $subdir === '' ? $root : $root . DIRECTORY_SEPARATOR . $subdir;
        if (!mkdir($target, 0777, true) && !is_dir($target)) {
            throw new RuntimeException(sprintf('无法创建工具自测目录：%s', $target));
        }

        return $root;
    }

    private static function writeTempFile(string $path, string $content): void
    {
        $dir = dirname($path);
        if (!is_dir($dir) && !mkdir($dir, 0777, true) && !is_dir($dir)) {
            throw new RuntimeException(sprintf('无法创建工具自测文件目录：%s', $dir));
        }

        if (file_put_contents($path, $content) === false) {
            throw new RuntimeException(sprintf('无法写入工具自测文件：%s', $path));
        }
    }

    private static function removeTempRoot(string $root): void
    {
        if (!is_dir($root)) {
            return;
        }

        $items = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST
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
