<?php

declare(strict_types=1);

/**
 * @return array{total: int, covered: int, percent: float}|null
 */
function coverageMetricsFromXml(string $xml): ?array
{
    if (preg_match('/<metrics\b([^>]*)>/', $xml, $matches) !== 1) {
        return null;
    }

    preg_match_all('/([A-Za-z_]+)="([^"]*)"/', $matches[1], $attributes, PREG_SET_ORDER);
    $values = [];
    foreach ($attributes as $attribute) {
        $values[$attribute[1]] = $attribute[2];
    }

    if (!isset($values['statements'], $values['coveredstatements'])) {
        return null;
    }

    $total = (int) $values['statements'];
    $covered = (int) $values['coveredstatements'];
    if ($total <= 0) {
        return null;
    }

    return [
        'total' => $total,
        'covered' => $covered,
        'percent' => round($covered / $total * 100, 2),
    ];
}

function coverageCheckXml(string $xml, float $threshold): string
{
    $metrics = coverageMetricsFromXml($xml);
    if ($metrics === null) {
        throw new RuntimeException('无法从 Clover 报告读取覆盖率数据');
    }

    if ($metrics['percent'] < $threshold) {
        throw new RuntimeException(sprintf(
            '覆盖率 %.2f%% 低于阈值 %.2f%%（%d/%d）',
            $metrics['percent'],
            $threshold,
            $metrics['covered'],
            $metrics['total']
        ));
    }

    return sprintf('Coverage %.2f%% (%d/%d) meets %.2f%%', $metrics['percent'], $metrics['covered'], $metrics['total'], $threshold);
}

if (PHP_SAPI === 'cli' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    $path = $argv[1] ?? 'build/coverage.xml';
    $threshold = isset($argv[2]) ? (float) $argv[2] : 80.0;
    $xml = is_file($path) ? file_get_contents($path) : false;
    if ($xml === false) {
        fwrite(STDERR, sprintf("无法读取覆盖率报告：%s\n", $path));
        exit(1);
    }

    try {
        echo coverageCheckXml($xml, $threshold) . "\n";
    } catch (Throwable $error) {
        fwrite(STDERR, $error->getMessage() . "\n");
        exit(1);
    }
}
