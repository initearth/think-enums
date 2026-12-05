<?php

declare(strict_types=1);

/**
 * @return list<string>
 */
function docPhpMarkdownFiles(string $root): array
{
    $root = rtrim($root, DIRECTORY_SEPARATOR);
    $files = [];

    $readme = $root . DIRECTORY_SEPARATOR . 'README.md';
    if (is_file($readme)) {
        $files[] = $readme;
    }

    $docs = $root . DIRECTORY_SEPARATOR . 'docs';
    if (!is_dir($docs)) {
        sort($files);

        return $files;
    }

    $directory = new RecursiveDirectoryIterator($docs, FilesystemIterator::SKIP_DOTS);
    $filtered = new RecursiveCallbackFilterIterator($directory, static function (SplFileInfo $file): bool {
        if ($file->isDir()) {
            return !in_array($file->getFilename(), ['.git', 'cache', 'dist', 'node_modules', 'vendor'], true);
        }

        return str_ends_with($file->getFilename(), '.md');
    });

    foreach (new RecursiveIteratorIterator($filtered) as $file) {
        if ($file instanceof SplFileInfo && $file->isFile()) {
            $files[] = $file->getPathname();
        }
    }

    sort($files);

    return $files;
}

/**
 * @return list<array{line: int, code: string, skipped: bool}>
 */
function docPhpExtractSnippets(string $markdown): array
{
    $lines = preg_split('/\r\n|\n|\r/', $markdown) ?: [];
    $snippets = [];
    $inside = false;
    $startLine = 0;
    $info = '';
    $code = [];
    $skipped = false;

    foreach ($lines as $index => $line) {
        $lineNumber = $index + 1;

        if (!$inside) {
            if (preg_match('/^\s*```([^\r\n]*)$/', $line, $matches) !== 1) {
                continue;
            }

            $info = trim($matches[1]);
            if (strtolower((string) strtok($info, " \t")) !== 'php') {
                continue;
            }

            $inside = true;
            $startLine = $lineNumber;
            $code = [];
            $skipped = stripos($info, 'no-lint') !== false;

            for ($previous = $index - 1; $previous >= 0; $previous--) {
                if (trim($lines[$previous]) === '') {
                    continue;
                }
                if (str_contains($lines[$previous], '<!-- no-lint -->')) {
                    $skipped = true;
                }
                break;
            }

            continue;
        }

        if (preg_match('/^\s*```\s*$/', $line) === 1) {
            $snippets[] = [
                'line' => $startLine,
                'code' => implode("\n", $code),
                'skipped' => $skipped,
            ];
            $inside = false;

            continue;
        }

        $code[] = $line;
        if (str_contains($line, '<!-- no-lint -->')) {
            $skipped = true;
        }
    }

    if ($inside) {
        $snippets[] = [
            'line' => $startLine,
            'code' => implode("\n", $code),
            'skipped' => $skipped,
        ];
    }

    return $snippets;
}

/**
 * @return list<array{source: string, offset: int}>
 */
function docPhpLintSources(string $code): array
{
    $code = str_replace("\r\n", "\n", $code);
    if (preg_match('/<\?(php|=)/', $code) === 1) {
        return [['source' => $code . "\n", 'offset' => 0]];
    }

    $sources = [['source' => "<?php\n" . $code . "\n", 'offset' => -1]];

    if (preg_match('/\A\s*(?:(?:public|protected|private|static|final|abstract|readonly)\s+)*function\b/', $code) === 1) {
        $sources[] = [
            'source' => "<?php\nfinal class __DocSnippet\n{\n" . $code . "\n}\n",
            'offset' => -3,
        ];
        $sources[] = [
            'source' => "<?php\ninterface __DocSnippet\n{\n" . $code . "\n}\n",
            'offset' => -3,
        ];
    }

    return $sources;
}

/**
 * @return array{message: string, line: int}|null
 */
function docPhpLintSource(string $source): ?array
{
    $file = tempnam(sys_get_temp_dir(), 'think-enums-doc-php-');
    if ($file === false) {
        return ['message' => '无法创建临时文件', 'line' => 1];
    }

    try {
        if (file_put_contents($file, $source) === false) {
            return ['message' => '无法写入临时文件', 'line' => 1];
        }

        $command = escapeshellarg(PHP_BINARY) . ' -l ' . escapeshellarg($file) . ' 2>&1';
        $output = [];
        $status = 0;
        exec($command, $output, $status);
        if ($status === 0) {
            return null;
        }

        $message = implode("\n", $output);
        $line = 1;
        if (preg_match('/on line (\d+)/', $message, $matches) === 1) {
            $line = (int) $matches[1];
        }

        $message = str_replace($file, '<snippet>', $message);
        $message = (string) preg_replace('/\s+on line \d+/', '', $message);
        $message = trim((string) preg_replace('/^Errors parsing <snippet>\.?$/m', '', $message));

        return ['message' => $message === '' ? 'php -l 检查失败' : $message, 'line' => $line];
    } finally {
        @unlink($file);
    }
}

/**
 * @return list<string>
 */
function collectDocPhpErrors(string $root): array
{
    $errors = [];
    $prefix = rtrim($root, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;

    foreach (docPhpMarkdownFiles($root) as $file) {
        $markdown = file_get_contents($file);
        if ($markdown === false) {
            $errors[] = sprintf('%s: 无法读取文件', str_replace($prefix, '', $file));

            continue;
        }

        foreach (docPhpExtractSnippets($markdown) as $snippet) {
            if ($snippet['skipped']) {
                continue;
            }

            $relative = str_replace('\\', '/', str_replace($prefix, '', $file));
            $reported = null;
            foreach (docPhpLintSources($snippet['code']) as $variant) {
                $result = docPhpLintSource($variant['source']);
                if ($result === null) {
                    $reported = null;

                    break;
                }

                $reported = [
                    'message' => $result['message'],
                    'line' => max($snippet['line'], $snippet['line'] + $result['line'] + $variant['offset'] - 1),
                ];
            }

            if ($reported !== null) {
                $errors[] = sprintf('%s:%d: PHP 代码块语法错误：%s', $relative, $reported['line'], $reported['message']);
            }
        }
    }

    return $errors;
}

if (PHP_SAPI === 'cli' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    $errors = collectDocPhpErrors(dirname(__DIR__));
    if ($errors !== []) {
        fwrite(STDERR, "文档 PHP 代码块存在语法错误：\n - " . implode("\n - ", $errors) . "\n");
        exit(1);
    }

    echo "Docs PHP snippets are valid.\n";
}
