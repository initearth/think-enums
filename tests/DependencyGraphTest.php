<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use PHPUnit\Framework\TestCase;

final class DependencyGraphTest extends TestCase
{
    /**
     * @var array<string, list<string>>
     */
    private const ALLOWED_EDGES = [
        'contract' => ['i18n'],
        'enums' => ['contract', 'support'],
        'exception' => [],
        'facade' => ['i18n'],
        'i18n' => ['contract', 'exception', 'internal'],
        'internal' => ['contract', 'exception'],
        'service' => ['i18n'],
        'support' => ['contract', 'enums', 'exception', 'i18n', 'internal'],
    ];

    public function testProductionDependenciesStayWithinAllowedLayers(): void
    {
        foreach (self::sourceFiles() as $file) {
            $content = file_get_contents($file);
            self::assertIsString($content, $file);

            $from = self::directoryOf($file);
            self::assertArrayHasKey($from, self::ALLOWED_EDGES, $file);

            preg_match_all('/(?<![\w\\\\])Initearth\\\\ThinkEnums\\\\([a-z]+)\\\\/', $content, $matches);
            $targets = array_values(array_unique($matches[1]));
            foreach ($targets as $to) {
                if ($to === $from) {
                    continue;
                }

                self::assertContains(
                    $to,
                    self::ALLOWED_EDGES[$from],
                    sprintf('%s must not depend on the %s layer', self::relativePath($file), $to)
                );
            }
        }
    }

    /**
     * @return list<string>
     */
    private static function sourceFiles(): array
    {
        $root = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'src';
        $files = [];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if ($file->isFile() && $file->getExtension() === 'php') {
                $files[] = $file->getPathname();
            }
        }

        sort($files, SORT_STRING);

        return $files;
    }

    private static function relativePath(string $file): string
    {
        $prefix = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR;

        return str_replace(DIRECTORY_SEPARATOR, '/', substr($file, strlen($prefix)));
    }

    private static function directoryOf(string $file): string
    {
        $relative = self::relativePath($file);
        $directory = strstr($relative, '/', true);
        self::assertIsString($directory, $relative);

        return $directory;
    }
}
