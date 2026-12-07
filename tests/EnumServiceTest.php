<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use Initearth\ThinkEnums\facade\EnumLabel;
use Initearth\ThinkEnums\i18n\EnumI18n;
use Initearth\ThinkEnums\internal\LabelCache;
use Initearth\ThinkEnums\internal\TranslationSource;
use Initearth\ThinkEnums\service\EnumService;
use PHPUnit\Framework\Assert;
use PHPUnit\Framework\TestCase;
use think\App;
use think\Container;
use think\Event;
use think\event\HttpEnd;

final class EnumServiceTest extends TestCase
{
    private function langPath(EnumI18n $i18n): string
    {
        $source = (new \ReflectionProperty(EnumI18n::class, 'source'))->getValue($i18n);
        self::assertInstanceOf(TranslationSource::class, $source);

        return (string) (new \ReflectionProperty(TranslationSource::class, 'langPath'))->getValue($source);
    }

    public function testComposerDeclaresThinkServiceWithoutConfig(): void
    {
        $root = dirname(__DIR__);
        $content = file_get_contents($root . '/composer.json');
        self::assertIsString($content);

        /** @var array{extra?: array{think?: array{services?: list<string>, config?: mixed}}} $composer */
        $composer = json_decode($content, true, 512, JSON_THROW_ON_ERROR);

        self::assertSame([EnumService::class], $composer['extra']['think']['services'] ?? null);
        self::assertArrayNotHasKey('config', $composer['extra']['think']);
    }

    public function testRegistersBindingsAndFacade(): void
    {
        $previous = Container::getInstance();
        $app = new App(dirname(__DIR__));

        try {
            (new EnumService($app))->register();

            self::assertInstanceOf(EnumI18n::class, $app->make(EnumI18n::class));
            self::assertSame($app->make(EnumI18n::class), EnumLabel::instance());
        } finally {
            Container::setInstance($previous);
        }
    }

    public function testUsesFrameworkLangPathByDefault(): void
    {
        $previous = Container::getInstance();
        $app = new App(dirname(__DIR__));

        try {
            (new EnumService($app))->register();

            self::assertSame(
                rtrim($app->getAppPath() . 'lang', '/\\'),
                $this->langPath($app->make(EnumI18n::class)),
            );
        } finally {
            Container::setInstance($previous);
        }
    }

    public function testUsesFrameworkLangPathAfterSetAppPathWithoutTrailingSeparator(): void
    {
        $previous = Container::getInstance();
        $app = new App(dirname(__DIR__));
        $app->setAppPath(dirname(__DIR__) . '/custom-app');

        try {
            (new EnumService($app))->register();

            self::assertSame(
                dirname(__DIR__) . '/custom-app' . DIRECTORY_SEPARATOR . 'lang',
                $this->langPath($app->make(EnumI18n::class)),
            );
        } finally {
            Container::setInstance($previous);
        }
    }

    public function testLangPathConfigOverridesDefault(): void
    {
        $previous = Container::getInstance();
        $app = new App(dirname(__DIR__));
        $path = dirname(__DIR__) . '/tests/lang';
        $app->config->set(['lang_path' => $path], 'lang');

        try {
            (new EnumService($app))->register();

            self::assertSame(rtrim($path, '/\\'), $this->langPath($app->make(EnumI18n::class)));
        } finally {
            Container::setInstance($previous);
        }
    }

    public function testTopLevelLangPathConfigOverridesDefault(): void
    {
        $previous = Container::getInstance();
        $app = new App(dirname(__DIR__));
        $path = dirname(__DIR__) . '/tests/lang';
        $app->config->set(['lang_path' => $path]);

        try {
            (new EnumService($app))->register();

            self::assertSame(rtrim($path, '/\\'), $this->langPath($app->make(EnumI18n::class)));
        } finally {
            Container::setInstance($previous);
        }
    }

    public function testFacadeProxiesLabelToBoundResolver(): void
    {
        $previous = Container::getInstance();
        $app = new App(dirname(__DIR__));

        try {
            (new EnumService($app))->register();
            $app->config->set(['lang_path' => dirname(__DIR__) . '/tests/lang'], 'lang');

            self::assertSame('管理员', EnumLabel::label(\Initearth\ThinkEnums\tests\fixtures\TestIntEnum::ADMIN));
        } finally {
            Container::setInstance($previous);
        }
    }

    public function testHttpEndListenerClearsDescriptionCache(): void
    {
        $previous = Container::getInstance();
        $app = new App(dirname(__DIR__));
        $resolver = new EnumI18n($app->make('lang'), dirname(__DIR__) . '/tests/lang');
        $app->instance(EnumI18n::class, $resolver);

        $listener = null;
        $event = $this->createMock(Event::class);
        $event->expects($this->once())
            ->method('listen')
            ->with(HttpEnd::class, Assert::callback(static function (mixed $value) use (&$listener): bool {
                $listener = $value;

                return is_callable($value);
            }));
        $app->instance('event', $event);

        try {
            (new EnumService($app))->boot();

            $this->setLabelItems($resolver, ['占用' => '值']);
            self::assertCount(1, $this->labelItems($resolver));

            self::assertIsCallable($listener);
            $listener();

            self::assertSame([], $this->labelItems($resolver));
        } finally {
            Container::setInstance($previous);
        }
    }

    public function testHttpEndListenerSkipsUnusedDescriptionService(): void
    {
        $previous = Container::getInstance();
        $app = new App(dirname(__DIR__));

        $listener = null;
        $event = $this->createMock(Event::class);
        $event->expects($this->once())
            ->method('listen')
            ->with(HttpEnd::class, Assert::callback(static function (mixed $value) use (&$listener): bool {
                $listener = $value;

                return is_callable($value);
            }));
        $app->instance('event', $event);

        try {
            (new EnumService($app))->boot();

            self::assertIsCallable($listener);
            $listener();

            self::assertFalse($app->exists(EnumI18n::class));
        } finally {
            Container::setInstance($previous);
        }
    }

    public function testDebugListenerReportsResolvedPathAndClears(): void
    {
        $previous = Container::getInstance();
        $app = new App(dirname(__DIR__));
        $events = [];
        $service = new EnumService($app);
        $service->setDebugListener(static function (string $event, array $context) use (&$events): void {
            $events[] = [$event, $context];
        });

        try {
            $service->register();
            $app->make(EnumI18n::class);
            $service->boot();
            $app->event->trigger(HttpEnd::class);
            $app->event->trigger(HttpEnd::class);

            self::assertSame('resolve', $events[0][0] ?? null);
            self::assertSame(rtrim($app->getAppPath() . 'lang', '/\\'), $events[0][1]['langPath'] ?? null);
            self::assertSame(['clear', ['cleared' => true, 'count' => 1]], $events[1] ?? null);
            self::assertSame(['clear', ['cleared' => true, 'count' => 2]], $events[2] ?? null);
        } finally {
            Container::setInstance($previous);
        }
    }

    public function testHttpEndEventClearsCacheWithRealEvent(): void
    {
        $previous = Container::getInstance();
        $app = new App(dirname(__DIR__));
        $resolver = new EnumI18n($app->make('lang'), dirname(__DIR__) . '/tests/lang');
        $app->instance(EnumI18n::class, $resolver);

        try {
            (new EnumService($app))->boot();

            $this->setLabelItems($resolver, ['占用' => '值']);

            $app->event->trigger(HttpEnd::class);

            self::assertSame([], $this->labelItems($resolver));
        } finally {
            Container::setInstance($previous);
        }
    }

    private function labelCache(EnumI18n $i18n): LabelCache
    {
        $cache = (new \ReflectionProperty(EnumI18n::class, 'labels'))->getValue($i18n);
        self::assertInstanceOf(LabelCache::class, $cache);

        return $cache;
    }

    /** @return array<array-key, mixed> */
    private function labelItems(EnumI18n $i18n): array
    {
        $items = (new \ReflectionProperty(LabelCache::class, 'items'))->getValue($this->labelCache($i18n));
        self::assertIsArray($items);

        return $items;
    }

    /** @param array<array-key, mixed> $items */
    private function setLabelItems(EnumI18n $i18n, array $items): void
    {
        (new \ReflectionProperty(LabelCache::class, 'items'))->setValue($this->labelCache($i18n), $items);
    }
}
