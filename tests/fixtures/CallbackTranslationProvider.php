<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests\fixtures;

use Initearth\ThinkEnums\support\contracts\TranslationProvider;

final class CallbackTranslationProvider implements TranslationProvider
{
    /**
     * @param \Closure(string): ?string $callback
     */
    public function __construct(private readonly \Closure $callback)
    {
    }

    public function translate(string $key): ?string
    {
        return ($this->callback)($key);
    }

    public function cacheKey(): string
    {
        return '';
    }

    public function identity(): string
    {
        return self::class;
    }
}
