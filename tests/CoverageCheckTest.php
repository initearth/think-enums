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

    public function testItChecksAllMetrics(): void
    {
        $summary = \coverageCheckXml(self::xml(100, 82, 50, 43, 200, 130), [
            'statements' => 80.0,
            'methods' => 80.0,
            'conditionals' => 60.0,
        ]);

        self::assertStringContainsString('语句 82.00%', $summary);
        self::assertStringContainsString('方法 86.00%', $summary);
        self::assertStringContainsString('条件 65.00%', $summary);
    }

    public function testItRejectsLowMethodCoverage(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('方法覆盖率 60.00% 低于阈值 80.00%');
        \coverageCheckXml(self::xml(100, 82, 50, 30), ['statements' => 80.0, 'methods' => 80.0]);
    }

    public function testItRejectsLowConditionalCoverage(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('条件覆盖率 45.00% 低于阈值 60.00%');
        \coverageCheckXml(self::xml(100, 82, 50, 43, 200, 90), ['conditionals' => 60.0]);
    }

    public function testItParsesThresholdArguments(): void
    {
        self::assertSame(
            ['statements' => 85.0, 'methods' => 75.0, 'conditionals' => 55.0],
            \coverageParseThresholdArguments(['--statements=85', '--methods=75', '--conditionals=55'])
        );
    }

    public function testItAcceptsBareNumericThreshold(): void
    {
        self::assertSame(
            ['statements' => 85.0, 'methods' => 70.0, 'conditionals' => 50.0],
            \coverageParseThresholdArguments(['85'])
        );
    }

    public function testItRejectsUnknownAndOutOfRangeThresholdArguments(): void
    {
        try {
            \coverageParseThresholdArguments(['--bogus=1']);
            self::fail('Expected InvalidArgumentException for unknown argument');
        } catch (\InvalidArgumentException) {
        }

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('必须在 0 到 100 之间');
        \coverageParseThresholdArguments(['--methods=101']);
    }

    private static function xml(
        int $statements,
        int $coveredStatements,
        int $methods = 10,
        int $coveredMethods = 10,
        int $conditionals = 20,
        int $coveredConditionals = 20
    ): string {
        // 真实 PHPUnit Clover 报告：类级/文件级 <metrics> 在前，项目级 <metrics> 是 <project> 的直接子节点且在最后。
        return sprintf(
            '<?xml version="1.0"?><coverage><project><file name="src/Foo.php"><class name="Foo"><metrics statements="2" coveredstatements="2" methods="1" coveredmethods="1" conditionals="1" coveredconditionals="1"/></class><metrics statements="2" coveredstatements="2" methods="1" coveredmethods="1" conditionals="1" coveredconditionals="1"/></file><metrics statements="%d" coveredstatements="%d" methods="%d" coveredmethods="%d" conditionals="%d" coveredconditionals="%d"/></project></coverage>',
            $statements,
            $coveredStatements,
            $methods,
            $coveredMethods,
            $conditionals,
            $coveredConditionals
        );
    }
}
