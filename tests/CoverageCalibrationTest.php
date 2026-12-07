<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/tools/calibrate-coverage.php';

final class CoverageCalibrationTest extends TestCase
{
    public function testItSuggestsThresholdsWithSafetyMargin(): void
    {
        $suggestions = \coverageSuggestedThresholds(self::xml(), 2.0);

        self::assertSame([
            'statements' => 80.0,
            'methods' => 84.0,
            'conditionals' => 63.0,
        ], $suggestions);
    }

    public function testItRejectsReportsWithoutMetrics(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('无法从 Clover 报告读取覆盖率数据');
        \coverageSuggestedThresholds('<coverage><project /></coverage>');
    }

    private static function xml(): string
    {
        return '<?xml version="1.0"?><coverage><project><file name="src/Foo.php"><class name="Foo"><metrics statements="5" coveredstatements="5" methods="2" coveredmethods="2" conditionals="3" coveredconditionals="3"/></class><metrics statements="5" coveredstatements="5" methods="2" coveredmethods="2" conditionals="3" coveredconditionals="3"/></file><metrics statements="100" coveredstatements="82" methods="50" coveredmethods="43" conditionals="200" coveredconditionals="130"/></project></coverage>';
    }
}
