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
}
