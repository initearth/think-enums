<?php

declare(strict_types=1);

use Initearth\ThinkEnums\contract\EnhancedEnum;
use Initearth\ThinkEnums\enums\HttpStatusCode;
use Initearth\ThinkEnums\enums\ResolveMode;
use Initearth\ThinkEnums\exception\DuplicateValueException;
use Initearth\ThinkEnums\facade\EnumLabel;
use Initearth\ThinkEnums\i18n\EnumI18n;
use Initearth\ThinkEnums\support\EnumEnhance;

require dirname(__DIR__) . '/vendor/autoload.php';

/**
 * @return array<class-string, string>
 */
function apiDocTargets(): array
{
    return [
        EnumEnhance::class => 'docs/api/enum-enhance.md',
        EnumI18n::class => 'docs/api/enum-i18n.md',
        EnumLabel::class => 'docs/api/enum-i18n.md',
        EnhancedEnum::class => 'docs/api/types.md',
        ResolveMode::class => 'docs/api/types.md',
        HttpStatusCode::class => 'docs/api/types.md',
        DuplicateValueException::class => 'docs/api/types.md',
    ];
}

function apiDocNormalizeType(string $type): string
{
    $type = trim($type);
    if (str_starts_with($type, '?')) {
        $type = substr($type, 1) . '|null';
    }

    $parts = preg_split('/\s*\|\s*/', $type) ?: [$type];
    $parts = array_map(static function (string $part): string {
        $part = trim($part);
        if (str_contains($part, '\\')) {
            $segments = explode('\\', ltrim($part, '\\'));

            return (string) end($segments);
        }

        return $part;
    }, $parts);
    $parts = array_values(array_unique($parts));
    sort($parts, SORT_STRING);

    return implode('|', $parts);
}

function apiDocNormalizeParamType(string $type): string
{
    $type = trim((string) preg_replace('/^\.\.\.\s*/', '', trim($type)));
    while (preg_match('/^(public|protected|private|readonly)\b\s*/', $type, $matches) === 1) {
        $type = trim(substr($type, strlen($matches[0])));
    }

    return apiDocNormalizeType($type);
}

/**
 * @return array{name: string, type: string}|null
 */
function apiDocParseParameter(string $parameter): ?array
{
    $parameter = trim((string) preg_replace('/\s*=.*$/s', '', trim($parameter)));
    if ($parameter === '' || preg_match('/(?:^|\s)\$([A-Za-z_]\w*)\s*$/', $parameter, $matches) !== 1) {
        return null;
    }

    $type = trim(substr($parameter, 0, strlen($parameter) - strlen($matches[0])));

    return [
        'name' => $matches[1],
        'type' => $type === '' ? 'mixed' : apiDocNormalizeParamType($type),
    ];
}

/**
 * @param list<array{name: string, type: string}> $parameters
 */
function apiDocFormatSignature(string $name, array $parameters, string $returnType): string
{
    $parts = [];
    foreach ($parameters as $parameter) {
        $parts[] = $parameter['type'] . ' $' . $parameter['name'];
    }

    $signature = $name . '(' . implode(', ', $parts) . ')';

    return $returnType === '' ? $signature : $signature . ': ' . apiDocNormalizeType($returnType);
}

function apiDocTypeToString(?ReflectionType $type): string
{
    return $type === null ? 'mixed' : (string) $type;
}

function apiDocReflectionSignature(ReflectionMethod $method): string
{
    $parameters = [];
    foreach ($method->getParameters() as $parameter) {
        $parameters[] = [
            'name' => $parameter->getName(),
            'type' => apiDocNormalizeType(apiDocTypeToString($parameter->getType())),
        ];
    }

    if ($method->isConstructor()) {
        return apiDocFormatSignature($method->getName(), $parameters, '');
    }

    return apiDocFormatSignature($method->getName(), $parameters, apiDocTypeToString($method->getReturnType()));
}

function apiDocSignatureScore(string $signature): int
{
    return (str_contains($signature, ':') ? 100 : 0) + substr_count($signature, '$');
}

/**
 * @param array<string, string> $signatures
 */
function apiDocRememberSignature(array &$signatures, string $name, string $signature): void
{
    if (!isset($signatures[$name]) || apiDocSignatureScore($signature) > apiDocSignatureScore($signatures[$name])) {
        $signatures[$name] = $signature;
    }
}

/**
 * @param string $parameterText
 * @return list<array{name: string, type: string}>|null
 */
function apiDocParseParameters(string $parameterText): ?array
{
    $parameters = [];
    foreach (explode(',', $parameterText) as $parameter) {
        if (trim($parameter) === '') {
            continue;
        }

        $parsed = apiDocParseParameter($parameter);
        if ($parsed === null) {
            return null;
        }

        $parameters[] = $parsed;
    }

    return $parameters;
}

/**
 * @return array<string, string>
 */
function apiDocParseSignatures(string $markdown): array
{
    $signatures = [];

    if (preg_match_all('/`([^`\r\n]+)`/', $markdown, $matches) > 0) {
        foreach ($matches[1] as $candidate) {
            $candidate = str_replace('\\|', '|', $candidate);
            if (preg_match('/\A([A-Za-z_]\w*)\s*\(([^()]*)\)(?:\s*:\s*(.+))?\z/s', $candidate, $match) !== 1) {
                continue;
            }
            if ($match[2] !== '' && !str_contains($match[2], '$')) {
                continue;
            }

            $parameters = apiDocParseParameters($match[2]);
            if ($parameters === null) {
                continue;
            }

            $returnType = isset($match[3]) ? trim($match[3]) : '';
            apiDocRememberSignature($signatures, $match[1], apiDocFormatSignature($match[1], $parameters, $returnType));
        }
    }

    if (preg_match_all('/\bfunction\s+([A-Za-z_]\w*)\s*\(([^)]*)\)\s*(?::\s*([A-Za-z_\\\\|?\s<>]+))?/s', $markdown, $matches, PREG_SET_ORDER) > 0) {
        foreach ($matches as $match) {
            $parameters = apiDocParseParameters($match[2]);
            if ($parameters === null) {
                continue;
            }

            $returnType = isset($match[3]) ? trim($match[3]) : '';
            apiDocRememberSignature($signatures, $match[1], apiDocFormatSignature($match[1], $parameters, $returnType));
        }
    }

    return $signatures;
}

/**
 * @param array<class-string, string>|null $targets
 * @return list<string>
 */
function collectApiDocErrors(string $root, ?array $targets = null): array
{
    $targets ??= apiDocTargets();
    $errors = [];

    foreach ($targets as $class => $relativeDoc) {
        $path = rtrim($root, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativeDoc);
        $doc = is_file($path) ? file_get_contents($path) : '';
        $doc = $doc === false ? '' : $doc;
        $documented = apiDocParseSignatures($doc);

        $reflection = new ReflectionClass($class);
        $classFile = $reflection->getFileName();
        $shortName = $reflection->getShortName();
        if (!str_contains($doc, $shortName)) {
            $errors[] = sprintf('%s: 类 %s 未出现在 %s', $class, $shortName, $relativeDoc);
        }

        foreach ($reflection->getReflectionConstants() as $constant) {
            if ($reflection->isEnum() || !$constant->isPublic()) {
                continue;
            }
            if ($constant->getDeclaringClass()->getName() !== $reflection->getName()) {
                continue;
            }
            if (preg_match('/\b' . preg_quote($constant->getName(), '/') . '\b/', $doc) !== 1) {
                $errors[] = sprintf('%s::%s 常量未出现在 %s', $class, $constant->getName(), $relativeDoc);
            }
        }

        foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            if ($method->getDeclaringClass()->getName() !== $reflection->getName()) {
                continue;
            }

            $name = $method->getName();
            if (str_starts_with($name, '__') && $name !== '__construct') {
                continue;
            }

            $methodFile = $method->getFileName();
            if ($classFile !== false && $methodFile !== false && realpath($methodFile) !== realpath($classFile)) {
                continue;
            }
            if ($reflection->isEnum() && in_array($name, ['cases', 'from', 'tryFrom'], true)) {
                continue;
            }

            if (!array_key_exists($name, $documented)) {
                $errors[] = sprintf('%s::%s() 未出现在 %s', $class, $name, $relativeDoc);

                continue;
            }

            $expected = apiDocReflectionSignature($method);
            if ($documented[$name] !== $expected) {
                $errors[] = sprintf(
                    '%s::%s() 签名漂移：文档 %s，实际 %s（%s）',
                    $class,
                    $name,
                    $documented[$name],
                    $expected,
                    $relativeDoc
                );
            }
        }
    }

    return $errors;
}

/**
 * @param array<class-string, string>|null $targets
 * @return list<string>
 */
function collectMissingApiDocs(string $root, ?array $targets = null): array
{
    return collectApiDocErrors($root, $targets);
}

if (PHP_SAPI === 'cli' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    $errors = collectApiDocErrors(dirname(__DIR__));
    if ($errors !== []) {
        fwrite(STDERR, "API 文档与代码不一致：\n - " . implode("\n - ", $errors) . "\n");
        exit(1);
    }

    echo "API docs are in sync.\n";
}
