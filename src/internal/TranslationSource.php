<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\internal;

/**
 * 默认翻译源：从 <langPath>/<langset>/<group>.php 读取原始语言数据。
 *
 * @internal
 */
final class TranslationSource
{
    public function __construct(
        private readonly string $langPath,
        private readonly DiagnosticSink $diagnostics,
    ) {
    }

    /**
     * @return array<array-key, mixed>
     */
    public function load(string $langset, string $group): array
    {
        $this->assertPathSegment($langset, 'set');
        $this->assertPathSegment($group, 'group');

        $file = $this->langPath . DIRECTORY_SEPARATOR . $langset . DIRECTORY_SEPARATOR . $group . '.php';
        $data = is_file($file) ? require $file : [];
        if (!is_array($data)) {
            $this->diagnostics->report([
                'langset' => $langset,
                'group'   => $group,
                'class'   => '',
                'case'    => null,
                'reason'  => '语言文件顶层不是数组',
            ]);

            return [];
        }

        return $data;
    }

    private function assertPathSegment(string $value, string $kind): void
    {
        if (preg_match('/\A[A-Za-z0-9_-]+\z/', $value) !== 1) {
            throw new \InvalidArgumentException(sprintf('Invalid enum language %s "%s"', $kind, $value));
        }
    }
}
