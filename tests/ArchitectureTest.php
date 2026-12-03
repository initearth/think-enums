<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use PHPUnit\Framework\TestCase;

final class ArchitectureTest extends TestCase
{
    public function testSemanticLayerDoesNotDependOnThinkPHP(): void
    {
        $files = [
            __DIR__ . '/../src/EnhancedEnum.php',
            __DIR__ . '/../src/EnumEnhance.php',
            __DIR__ . '/../src/ResolveMode.php',
            __DIR__ . '/../src/DuplicateValueException.php',
            __DIR__ . '/../src/HttpStatusCode.php',
            __DIR__ . '/../src/Internal/EnumIndex.php',
        ];

        foreach ($files as $file) {
            $content = file_get_contents($file);
            self::assertIsString($content);
            self::assertDoesNotMatchRegularExpression('/(?<![\w\\\\])think\\\\/', $content, $file);
            self::assertStringNotContainsString('Container::', $content, $file);
            self::assertStringNotContainsString('app(', $content, $file);
        }
    }

    public function testOldPublicApiIsRemoved(): void
    {
        self::assertDirectoryDoesNotExist(__DIR__ . '/../src/support');
        self::assertDirectoryDoesNotExist(__DIR__ . '/../src/config');
        self::assertFileDoesNotExist(__DIR__ . '/../src/service/EnumService.php');
        self::assertFileDoesNotExist(__DIR__ . '/../src/facade/EnumDescription.php');
    }
}
