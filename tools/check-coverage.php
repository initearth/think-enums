<?php

declare(strict_types=1);

/**
 * 读取 Clover 报告中的项目级覆盖率指标。
 *
 * Clover 里每个文件、每个类都带一份 <metrics>，项目汇总的那份是
 * <project> 的直接子节点；只取首个 <metrics> 会拿到单个类的数字，
 * 让覆盖率门禁形同虚设。
 *
 * @return array<string, array{total: int, covered: int, percent: float}>|null
 */
function coverageAllMetricsFromXml(string $xml): ?array
{
    $document = new DOMDocument();
    $previous = libxml_use_internal_errors(true);
    $loaded   = $document->loadXML($xml);
    libxml_clear_errors();
    libxml_use_internal_errors($previous);

    if ($loaded !== true) {
        return null;
    }

    $projects = $document->getElementsByTagName('project');
    $project  = $projects->item(0);
    if (!$project instanceof DOMElement) {
        return null;
    }

    $keys = [
        'statements' => ['statements', 'coveredstatements'],
        'methods' => ['methods', 'coveredmethods'],
        'conditionals' => ['conditionals', 'coveredconditionals'],
    ];

    $metrics = [];
    foreach ($keys as $name => [$totalKey, $coveredKey]) {
        $element = null;
        foreach ($project->childNodes as $child) {
            if ($child instanceof DOMElement && $child->tagName === 'metrics' && $child->hasAttribute($totalKey)) {
                $element = $child;
                break;
            }
        }

        if ($element === null) {
            continue;
        }

        $total = (int) $element->getAttribute($totalKey);
        $covered = (int) $element->getAttribute($coveredKey);
        if ($total < 0 || $covered < 0 || $covered > $total) {
            return null;
        }

        $metrics[$name] = [
            'total' => $total,
            'covered' => $covered,
            'percent' => $total === 0 ? 100.0 : round($covered / $total * 100, 2),
        ];
    }

    return $metrics === [] ? null : $metrics;
}

/**
 * @return array{total: int, covered: int, percent: float}|null
 */
function coverageMetricsFromXml(string $xml): ?array
{
    return coverageAllMetricsFromXml($xml)['statements'] ?? null;
}

/**
 * @return array{statements: float, methods: float, conditionals: float}
 */
function coverageDefaultThresholds(): array
{
    return [
        'statements' => 80.0,
        'methods' => 70.0,
        'conditionals' => 50.0,
    ];
}

function coverageMetricLabel(string $name): string
{
    return match ($name) {
        'statements' => '语句',
        'methods' => '方法',
        'conditionals' => '条件',
        default => $name,
    };
}

/**
 * @param list<string> $arguments
 * @return array{statements: float, methods: float, conditionals: float}
 */
function coverageParseThresholdArguments(array $arguments): array
{
    $thresholds = coverageDefaultThresholds();
    foreach ($arguments as $argument) {
        if (is_numeric($argument)) {
            $thresholds['statements'] = (float) $argument;

            continue;
        }

        if (preg_match('/^--(statements|methods|conditionals)=(.+)$/', $argument, $matches) !== 1) {
            throw new InvalidArgumentException(sprintf('未知参数：%s', $argument));
        }

        $value = (float) $matches[2];
        if ($value < 0 || $value > 100) {
            throw new InvalidArgumentException(sprintf('%s 阈值必须在 0 到 100 之间', $matches[1]));
        }

        $thresholds[$matches[1]] = $value;
    }

    return $thresholds;
}

/**
 * @param float|array<string, float> $thresholds
 */
function coverageCheckXml(string $xml, float|array $thresholds): string
{
    $metrics = coverageAllMetricsFromXml($xml);
    if ($metrics === null) {
        throw new RuntimeException('无法从 Clover 报告读取覆盖率数据');
    }

    $thresholds = is_array($thresholds) ? $thresholds : ['statements' => $thresholds];
    $summaries = [];
    $failures = [];
    foreach ($thresholds as $name => $threshold) {
        if (!isset($metrics[$name])) {
            continue;
        }

        $metric = $metrics[$name];
        $label = coverageMetricLabel($name);
        $summaries[] = sprintf(
            '%s %.2f%% (%d/%d) / %.2f%%',
            $label,
            $metric['percent'],
            $metric['covered'],
            $metric['total'],
            $threshold
        );

        if ($metric['percent'] < $threshold) {
            $failures[] = sprintf(
                '%s覆盖率 %.2f%% 低于阈值 %.2f%%（%d/%d）',
                $label,
                $metric['percent'],
                $threshold,
                $metric['covered'],
                $metric['total']
            );
        }
    }

    if ($failures !== []) {
        throw new RuntimeException(implode('；', $failures));
    }

    return sprintf('Coverage %s', implode(', ', $summaries));
}

if (PHP_SAPI === 'cli' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    $path = $argv[1] ?? 'build/coverage.xml';
    $xml = is_file($path) ? file_get_contents($path) : false;
    if ($xml === false) {
        fwrite(STDERR, sprintf("无法读取覆盖率报告：%s\n", $path));
        exit(1);
    }

    try {
        $thresholds = coverageParseThresholdArguments(array_slice($argv, 2));
        echo coverageCheckXml($xml, $thresholds) . "\n";
    } catch (Throwable $error) {
        fwrite(STDERR, $error->getMessage() . "\n");
        exit(1);
    }
}
