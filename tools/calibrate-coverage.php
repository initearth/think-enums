<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/tools/check-coverage.php';

/**
 * @return array{statements: float, methods: float, conditionals: float}
 */
function coverageSuggestedThresholds(string $xml, float $margin = 2.0): array
{
    $metrics = coverageAllMetricsFromXml($xml);
    if ($metrics === null) {
        throw new RuntimeException('无法从 Clover 报告读取覆盖率数据');
    }

    $suggestions = [];
    foreach (['statements', 'methods', 'conditionals'] as $name) {
        if (!isset($metrics[$name])) {
            throw new RuntimeException(sprintf('Clover 报告缺少 %s 指标', $name));
        }

        $suggestions[$name] = max(0.0, floor(($metrics[$name]['percent'] - $margin) * 10) / 10);
    }

    return $suggestions;
}

if (PHP_SAPI === 'cli' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    $path = $argv[1] ?? 'build/coverage.xml';
    $margin = isset($argv[2]) ? (float) $argv[2] : 2.0;
    $xml = is_file($path) ? file_get_contents($path) : false;
    if ($xml === false) {
        fwrite(STDERR, sprintf("无法读取覆盖率报告：%s\n", $path));
        exit(1);
    }

    try {
        $metrics = coverageAllMetricsFromXml($xml);
        if ($metrics === null) {
            throw new RuntimeException('无法从 Clover 报告读取覆盖率数据');
        }

        $suggestions = coverageSuggestedThresholds($xml, $margin);
        echo sprintf(
            "覆盖率：语句 %.2f%%，方法 %.2f%%，条件 %.2f%%\n建议阈值：--statements=%.1f --methods=%.1f --conditionals=%.1f\n",
            $metrics['statements']['percent'],
            $metrics['methods']['percent'],
            $metrics['conditionals']['percent'],
            $suggestions['statements'],
            $suggestions['methods'],
            $suggestions['conditionals']
        );
    } catch (Throwable $error) {
        fwrite(STDERR, $error->getMessage() . "\n");
        exit(1);
    }
}
