<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/tools/check-api-docs.php';

final class ArchitectureTest extends TestCase
{
    private const ALLOWED_SOURCE_DIRECTORIES = [
        'contract',
        'enums',
        'exception',
        'facade',
        'i18n',
        'internal',
        'service',
        'support',
    ];

    private const INTERNAL_CONSUMERS = [
        'internal/EnumIndex.php',
        'i18n/EnumI18n.php',
        'support/EnumEnhance.php',
    ];

    /**
     * 语义层允许通过本包的 EnumI18n 间接耦合 ThinkPHP，
     * 但不得直接引用 think\* 或调用容器全局状态。
     */
    public function testSemanticLayerAvoidsDirectThinkPHPAndContainerAccess(): void
    {
        $files = [
            __DIR__ . '/../src/contract/EnhancedEnum.php',
            __DIR__ . '/../src/support/EnumEnhance.php',
            __DIR__ . '/../src/enums/ResolveMode.php',
            __DIR__ . '/../src/exception/DuplicateValueException.php',
            __DIR__ . '/../src/enums/HttpStatusCode.php',
            __DIR__ . '/../src/internal/EnumIndex.php',
        ];

        foreach ($files as $file) {
            $content = file_get_contents($file);
            self::assertIsString($content);
            self::assertDoesNotMatchRegularExpression('/(?<![\w\\\\])think\\\\/', $content, $file);
            self::assertStringNotContainsString('Container::', $content, $file);
            self::assertStringNotContainsString('app(', $content, $file);
        }
    }

    public function testLegacyRootFilesAreRemoved(): void
    {
        self::assertFileDoesNotExist(__DIR__ . '/../src/EnhancedEnum.php');
        self::assertFileDoesNotExist(__DIR__ . '/../src/EnumEnhance.php');
        self::assertFileDoesNotExist(__DIR__ . '/../src/ResolveMode.php');
        self::assertFileDoesNotExist(__DIR__ . '/../src/DuplicateValueException.php');
        self::assertFileDoesNotExist(__DIR__ . '/../src/HttpStatusCode.php');
        self::assertFileDoesNotExist(__DIR__ . '/../src/facade/EnumDescription.php');
    }

    public function testProductionCodeDoesNotDependOnTestFixtures(): void
    {
        foreach (self::sourceFiles() as $file) {
            $content = file_get_contents($file);
            self::assertIsString($content, $file);
            self::assertDoesNotMatchRegularExpression('/Initearth\\\\ThinkEnums\\\\tests\\\\/', $content, $file);
            self::assertDoesNotMatchRegularExpression('/(?<![\w\\\\])tests\\\\(?:fixtures|lang)\\\\/', $content, $file);
            self::assertStringNotContainsString('/tests/fixtures/', str_replace('\\', '/', $content), $file);
            self::assertStringNotContainsString('/tests/lang/', str_replace('\\', '/', $content), $file);
        }
    }

    public function testInternalTypesAreOnlyReferencedByTheirOwnDirectoryAndTrait(): void
    {
        foreach (self::sourceFiles() as $file) {
            $content = file_get_contents($file);
            self::assertIsString($content, $file);
            if (!str_contains($content, 'internal\\') && !str_contains($content, 'EnumIndex::')) {
                continue;
            }

            self::assertContains(
                self::relativeSourcePath($file),
                self::INTERNAL_CONSUMERS,
                sprintf('Production file %s must not depend on internal API', self::relativeSourcePath($file))
            );
        }
    }

    public function testPublicEntryPointsStayInExpectedDirectories(): void
    {
        foreach (self::sourceFiles() as $file) {
            $content = file_get_contents($file);
            self::assertIsString($content, $file);
            $relative = self::relativeSourcePath($file);
            $directory = strstr($relative, '/', true);
            self::assertIsString($directory, $relative);
            self::assertContains($directory, self::ALLOWED_SOURCE_DIRECTORIES, $relative);

            $type = self::declaredType($content);
            self::assertNotNull($type, $relative);
            [$namespace, $name] = $type;
            self::assertSame(self::expectedNamespace($relative), $namespace, $relative);
            self::assertNotSame('', $name, $relative);

            $isInternal = str_contains($content, '@internal');
            if ($directory === 'internal') {
                self::assertTrue($isInternal, $relative);
            } else {
                self::assertFalse($isInternal, $relative);
            }
        }
    }

    public function testPublicTypesAreRegisteredInTheManifest(): void
    {
        $registered = array_column(\publicApiTypes(), 'class');
        sort($registered);
        $public = self::publicTypes();
        sort($public);

        self::assertSame($public, $registered, 'Public types and tools/public-api.php must stay in sync.');

        foreach (\publicApiTypes() as $type) {
            self::assertFileExists(dirname(__DIR__) . '/' . $type['doc'], $type['class']);
        }
    }

    public function testFacadeStillProxiesEnumI18n(): void
    {
        $facade = new \ReflectionClass(\Initearth\ThinkEnums\facade\EnumLabel::class);
        self::assertTrue($facade->isFinal());
        self::assertTrue($facade->isSubclassOf(\think\Facade::class));

        $method = $facade->getMethod('getFacadeClass');
        self::assertTrue($method->isProtected());
        self::assertSame(\Initearth\ThinkEnums\i18n\EnumI18n::class, $method->invoke(null));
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

    private static function relativeSourcePath(string $file): string
    {
        $prefix = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR;

        return str_replace(DIRECTORY_SEPARATOR, '/', substr($file, strlen($prefix)));
    }

    /**
     * @return array{string, string}|null
     */
    private static function declaredType(string $content): ?array
    {
        if (preg_match('/^namespace\s+([^;\s]+)\s*;/m', $content, $namespace) !== 1) {
            return null;
        }
        if (preg_match('/^\s*(?:#\[[^\]]*\]\s*)*(?:(?:final|abstract|readonly)\s+)*(?:class|interface|trait|enum)\s+([A-Za-z_]\w*)/m', $content, $type) !== 1) {
            return null;
        }

        return [trim($namespace[1]), $type[1]];
    }

    /**
     * @return list<string>
     */
    private static function publicTypes(): array
    {
        $types = [];
        foreach (self::sourceFiles() as $file) {
            if (str_starts_with(self::relativeSourcePath($file), 'internal/')) {
                continue;
            }

            $content = file_get_contents($file);
            self::assertIsString($content, $file);
            $type = self::declaredType($content);
            self::assertNotNull($type, $file);
            [$namespace, $name] = $type;
            $types[] = $namespace . '\\' . $name;
        }

        return $types;
    }

    private static function expectedNamespace(string $relativePath): string
    {
        $segments = explode('/', substr($relativePath, 0, -4));
        array_pop($segments);

        return 'Initearth\\ThinkEnums' . ($segments === [] ? '' : '\\' . implode('\\', $segments));
    }
}
