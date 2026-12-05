<?php

declare(strict_types=1);

use Initearth\ThinkEnums\contract\EnhancedEnum;
use Initearth\ThinkEnums\enums\HttpStatusCode;
use Initearth\ThinkEnums\enums\ResolveMode;
use Initearth\ThinkEnums\exception\DuplicateValueException;
use Initearth\ThinkEnums\facade\EnumLabel;
use Initearth\ThinkEnums\i18n\EnumI18n;
use Initearth\ThinkEnums\service\EnumService;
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
        EnumService::class => 'docs/api/index.md',
        EnhancedEnum::class => 'docs/api/types.md',
        ResolveMode::class => 'docs/api/types.md',
        HttpStatusCode::class => 'docs/api/types.md',
        DuplicateValueException::class => 'docs/api/types.md',
    ];
}

/**
 * @return array<string, class-string>
 */
function apiDocClassMap(): array
{
    $map = [];
    foreach (array_keys(apiDocTargets()) as $class) {
        $map[(new ReflectionClass($class))->getShortName()] = $class;
    }

    return $map;
}

function apiDocResolveClass(string $name, ?string $contextClass): ?string
{
    $name = ltrim($name, '\\');
    if (($name === 'self' || $name === 'static') && $contextClass !== null) {
        return $contextClass;
    }
    if (class_exists($name) || interface_exists($name) || enum_exists($name)) {
        return $name;
    }

    return apiDocClassMap()[$name] ?? null;
}

function apiDocCanonicalValue(mixed $value): string
{
    if ($value instanceof UnitEnum) {
        return (new ReflectionClass($value))->getShortName() . '::' . $value->name;
    }
    if (is_array($value)) {
        $parts = [];
        foreach ($value as $key => $item) {
            $parts[] = apiDocCanonicalValue($key) . ' => ' . apiDocCanonicalValue($item);
        }

        return '[' . implode(', ', $parts) . ']';
    }

    return var_export($value, true);
}

function apiDocEvaluateDefault(string $expression, ?string $contextClass): ?string
{
    $expression = trim($expression);
    if ($expression === '') {
        return null;
    }

    if (preg_match("/^(['\"])(.*)\\1$/s", $expression, $matches) === 1) {
        $value = $matches[2];
        if ($matches[1] === "'") {
            $value = str_replace(["\\'", '\\\\'], ["'", '\\'], $value);
        }

        return apiDocCanonicalValue($value);
    }

    if (preg_match('/^(true|false|null)$/i', $expression, $matches) === 1) {
        return apiDocCanonicalValue(match (strtolower($matches[1])) {
            'true' => true,
            'false' => false,
            default => null,
        });
    }

    if (preg_match('/^-?\d+$/', $expression) === 1) {
        return apiDocCanonicalValue((int) $expression);
    }
    if (preg_match('/^-?\d+\.\d+$/', $expression) === 1) {
        return apiDocCanonicalValue((float) $expression);
    }
    if ($expression === '[]') {
        return '[]';
    }

    if (preg_match('/^\\\\?([A-Za-z_][A-Za-z0-9_\\\\]*)::([A-Za-z_]\w*)$/', $expression, $matches) === 1) {
        $class = apiDocResolveClass($matches[1], $contextClass);
        if ($class === null) {
            return null;
        }

        $constant = $class . '::' . $matches[2];

        return defined($constant) ? apiDocCanonicalValue(constant($constant)) : null;
    }

    return null;
}

/**
 * @return list<string>
 */
function apiDocSplitParameters(string $parameterText): array
{
    $parts = [];
    $current = '';
    $depth = 0;
    $quote = null;
    $length = strlen($parameterText);

    for ($index = 0; $index < $length; $index++) {
        $char = $parameterText[$index];
        if ($quote !== null) {
            $current .= $char;
            if ($char === $quote && ($index === 0 || $parameterText[$index - 1] !== '\\')) {
                $quote = null;
            }

            continue;
        }

        if ($char === "'" || $char === '"') {
            $quote = $char;
            $current .= $char;

            continue;
        }
        if ($char === '(' || $char === '[' || $char === '{') {
            $depth++;
        }
        if ($char === ')' || $char === ']' || $char === '}') {
            $depth--;
        }

        if ($char === ',' && $depth === 0) {
            $parts[] = trim($current);
            $current = '';

            continue;
        }

        $current .= $char;
    }

    $parts[] = trim($current);

    return array_values(array_filter($parts, static fn (string $part): bool => $part !== ''));
}

/**
 * @return array{name: string, type: string, default: string|null}|null
 */
function apiDocParseParameter(string $parameter, ?string $contextClass): ?array
{
    $expression = null;
    if (preg_match('/^(.*?)\s*=\s*(.+)$/s', trim($parameter), $matches) === 1) {
        $parameter = $matches[1];
        $expression = $matches[2];
    }

    if (preg_match('/(?:^|\s)\$([A-Za-z_]\w*)\s*$/', $parameter, $matches) !== 1) {
        return null;
    }

    $type = trim(substr($parameter, 0, strlen($parameter) - strlen($matches[0])));

    return [
        'name' => $matches[1],
        'type' => $type === '' ? 'mixed' : apiDocNormalizeParamType($type),
        'default' => $expression === null
            ? null
            : (apiDocEvaluateDefault($expression, $contextClass) ?? trim($expression)),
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
 * @param list<array{name: string, type: string, default: string|null}> $parameters
 */
function apiDocFormatSignature(string $name, array $parameters, string $returnType): string
{
    $parts = [];
    foreach ($parameters as $parameter) {
        $part = $parameter['type'] . ' $' . $parameter['name'];
        if ($parameter['default'] !== null) {
            $part .= ' = ' . $parameter['default'];
        }
        $parts[] = $part;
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
            'default' => $parameter->isDefaultValueAvailable()
                ? apiDocCanonicalValue($parameter->getDefaultValue())
                : null,
        ];
    }

    if ($method->isConstructor()) {
        return apiDocFormatSignature($method->getName(), $parameters, '');
    }

    return apiDocFormatSignature($method->getName(), $parameters, apiDocTypeToString($method->getReturnType()));
}

function apiDocSignatureScore(string $signature): int
{
    return (str_contains($signature, ':') ? 100 : 0)
        + substr_count($signature, '$') * 5
        + substr_count($signature, ' = ');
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
 * @return list<array{name: string, type: string, default: string|null}>|null
 */
function apiDocParseParameters(string $parameterText, ?string $contextClass): ?array
{
    $parameters = [];
    foreach (apiDocSplitParameters($parameterText) as $parameter) {
        $parsed = apiDocParseParameter($parameter, $contextClass);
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
function apiDocParseSignatures(string $markdown, ?string $contextClass = null): array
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

            $parameters = apiDocParseParameters($match[2], $contextClass);
            if ($parameters === null) {
                continue;
            }

            $returnType = isset($match[3]) ? trim($match[3]) : '';
            apiDocRememberSignature($signatures, $match[1], apiDocFormatSignature($match[1], $parameters, $returnType));
        }
    }

    if (preg_match_all('/\bfunction\s+([A-Za-z_]\w*)\s*\(([^)]*)\)\s*(?::\s*([A-Za-z_\\\\|?\s<>]+))?/s', $markdown, $matches, PREG_SET_ORDER) > 0) {
        foreach ($matches as $match) {
            $parameters = apiDocParseParameters($match[2], $contextClass);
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
 * @param ReflectionClass<object> $reflection
 * @return list<string>
 */
function apiDocEnumErrors(ReflectionClass $reflection, string $doc, string $relativeDoc): array
{
    if (!$reflection->isEnum()) {
        return [];
    }

    /** @var class-string<UnitEnum> $enumClass */
    $enumClass = $reflection->getName();
    $enum = new ReflectionEnum($enumClass);
    $shortName = $enum->getShortName();
    $cases = array_map(static fn (ReflectionEnumUnitCase $case): string => $case->getName(), $enum->getCases());
    $errors = [];

    if (count($cases) <= 10) {
        foreach ($cases as $case) {
            if (preg_match('/\b' . preg_quote($case, '/') . '\b/', $doc) !== 1) {
                $errors[] = sprintf('%s 的枚举成员 %s 未出现在 %s', $shortName, $case, $relativeDoc);
            }
        }
    }

    if (preg_match_all('/\b' . preg_quote($shortName, '/') . '::([A-Z][A-Z0-9_]*)\b/', $doc, $matches) > 0) {
        foreach (array_unique($matches[1]) as $case) {
            if (!in_array($case, $cases, true)) {
                $errors[] = sprintf('%s 引用了未知枚举成员 %s::%s', $relativeDoc, $shortName, $case);
            }
        }
    }

    return $errors;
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
        $documented = apiDocParseSignatures($doc, $class);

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

        array_push($errors, ...apiDocEnumErrors($reflection, $doc, $relativeDoc));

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
            if ($documented[$name] === $expected) {
                continue;
            }

            $withoutDefaults = static fn (string $signature): string => (string) preg_replace('/\s*=\s*[^,)]+/', '', $signature);
            $kind = $withoutDefaults($documented[$name]) === $withoutDefaults($expected) ? '默认值漂移' : '签名漂移';
            $errors[] = sprintf(
                '%s::%s() %s：文档 %s，实际 %s（%s）',
                $class,
                $name,
                $kind,
                $documented[$name],
                $expected,
                $relativeDoc
            );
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
