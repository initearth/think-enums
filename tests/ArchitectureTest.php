<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use PHPUnit\Framework\TestCase;

final class ArchitectureTest extends TestCase
{
    /**
     * 语义层允许通过本包的 EnumI18n 间接耦合 ThinkPHP，
     * 但不得直接引用 think\* 或调用容器全局状态。
     */
    public function testSemanticLayerAvoidsDirectThinkPHPAndContainerAccess(): void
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
