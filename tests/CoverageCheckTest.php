<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/tools/check-coverage.php';

final class CoverageCheckTest extends TestCase
{
    public function testItReadsCloverMetrics(): void
    {
        $metrics = \coverageMetricsFromXml(self::xml(100, 82));

        self::assertSame(['total' => 100, 'covered' => 82, 'percent' => 82.0], $metrics);
    }

    public function testItAcceptsCoverageAboveThreshold(): void
    {
        $summary = \coverageCheckXml(self::xml(100, 82), 80.0);

        self::assertStringContainsString('82.00%', $summary);
        self::assertStringContainsString('80.00%', $summary);
    }

    public function testItRejectsCoverageBelowThreshold(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('低于阈值 90.00%');
        \coverageCheckXml(self::xml(100, 82), 90.0);
    }

    private static function xml(int $total, int $covered): string
    {
        return sprintf(
            '<?xml version="1.0"?><coverage><project><metrics statements="%d" coveredstatements="%d"/></project></coverage>',
            $total,
            $covered
        );
    }
}
