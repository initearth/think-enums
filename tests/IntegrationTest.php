<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\tests;

use Initearth\ThinkEnums\facade\EnumDescription;
use Initearth\ThinkEnums\service\EnumService;
use Initearth\ThinkEnums\support\contracts\TranslationProvider;
use Initearth\ThinkEnums\support\i18n\DescriptionCache;
use Initearth\ThinkEnums\support\i18n\EnumDescriptionResolver;
use Initearth\ThinkEnums\support\i18n\ThinkLangProvider;
use Initearth\ThinkEnums\support\integration\EnumLangLoader;
use Initearth\ThinkEnums\tests\fixtures\TestStringEnum;
use PHPUnit\Framework\Assert;
use PHPUnit\Framework\TestCase;
use think\App;
use think\Config;
use think\Container;
use think\Event;
use think\event\HttpEnd;
use think\Lang;

final class IntegrationTest extends TestCase
{
    private function resolver(Lang $lang): EnumDescriptionResolver
    {
        return new EnumDescriptionResolver(new ThinkLangProvider($lang), new DescriptionCache());
    }

    public function testEnumLangLoader(): void
    {
        /** @var App $app */
        $app = Container::getInstance()->make('app');
        $lang = new Lang($app, ['allow_group' => true]);
        $descriptions = $this->resolver($lang);
        $loader = new EnumLangLoader($lang, $descriptions);

        self::assertSame('Active', TestStringEnum::from('active')->describe($descriptions));

        $loader->load(__DIR__ . '/lang/zh-cn/enums.php');

        self::assertSame(
            '激活',
            (new ThinkLangProvider($lang))->translate('enums.' . TestStringEnum::class . '.s:active')
        );
        self::assertSame('激活', TestStringEnum::from('active')->describe($descriptions));
    }

    public function testEnumLangLoaderDiscover(): void
    {
        /** @var App $app */
        $app = Container::getInstance()->make('app');
        $lang = new Lang($app, ['allow_group' => true]);
        $descriptions = $this->resolver($lang);

        (new EnumLangLoader($lang, $descriptions))->discover(__DIR__ . '/lang/zh-cn');

        self::assertSame(
            '激活',
            (new ThinkLangProvider($lang))->translate('enums.' . TestStringEnum::class . '.s:active')
        );
    }

    public function testServiceRegistersBindingsAndFacade(): void
    {
        $previous = Container::getInstance();
        $app = new App(dirname(__DIR__));

        try {
            (new EnumService($app))->register();

            self::assertInstanceOf(ThinkLangProvider::class, $app->make(TranslationProvider::class));
            self::assertInstanceOf(DescriptionCache::class, $app->make(DescriptionCache::class));
            self::assertInstanceOf(EnumDescriptionResolver::class, $app->make(EnumService::ACCESSOR));
            self::assertSame($app->make(EnumService::ACCESSOR), EnumDescription::instance());
            self::assertSame(256, $app->make(DescriptionCache::class)->maxEntries);
        } finally {
            Container::setInstance($previous);
        }
    }

    public function testComposerDeclaresThinkServiceAndPublishableConfig(): void
    {
        $root = dirname(__DIR__);
        $content = file_get_contents($root . '/composer.json');
        self::assertIsString($content);

        /** @var array{extra?: array{think?: array{services?: list<string>, config?: array<string, string>}}} $composer */
        $composer = json_decode($content, true, 512, JSON_THROW_ON_ERROR);

        self::assertSame([EnumService::class], $composer['extra']['think']['services'] ?? null);
        self::assertSame('src/config/think_enums.php', $composer['extra']['think']['config']['think_enums'] ?? null);
        self::assertFileExists($root . '/src/config/think_enums.php');
    }

    public function testRegistersHttpEndListenerWhenCacheCleanupIsEnabled(): void
    {
        $previous = Container::getInstance();

        $config = $this->createMock(Config::class);
        $config->method('get')->willReturn([]);

        $event = $this->createMock(Event::class);
        $event->expects($this->once())
            ->method('listen')
            ->with(HttpEnd::class, Assert::callback(static fn (mixed $listener): bool => is_callable($listener)));

        $app = $this->getMockBuilder(App::class)
            ->onlyMethods(['__get'])
            ->setConstructorArgs([dirname(__DIR__)])
            ->getMock();
        $app->method('__get')->willReturnCallback(
            static fn (string $name): object => match ($name) {
                'config' => $config,
                'event'  => $event,
                default  => throw new \InvalidArgumentException("Unexpected service: {$name}"),
            }
        );

        try {
            $service = new EnumService($app);
            $service->register();
            $service->boot();
        } finally {
            Container::setInstance($previous);
        }
    }

    public function testHonorsPublishedCacheConfigurationAndDisablesCleanup(): void
    {
        $previous = Container::getInstance();

        $config = $this->createMock(Config::class);
        $config->method('get')->willReturn([
            'description_cache' => [
                'max_entries'       => 7,
                'clear_on_http_end' => false,
            ],
        ]);

        $event = $this->createMock(Event::class);
        $event->expects($this->never())->method('listen');

        $app = $this->getMockBuilder(App::class)
            ->onlyMethods(['__get'])
            ->setConstructorArgs([dirname(__DIR__)])
            ->getMock();
        $app->method('__get')->willReturnCallback(
            static fn (string $name): object => match ($name) {
                'config' => $config,
                'event'  => $event,
                default  => throw new \InvalidArgumentException("Unexpected service: {$name}"),
            }
        );

        try {
            $service = new EnumService($app);
            $service->register();
            $service->boot();

            $cache = $app->make(DescriptionCache::class);
            self::assertInstanceOf(DescriptionCache::class, $cache);
            self::assertSame(7, $cache->maxEntries);
        } finally {
            Container::setInstance($previous);
        }
    }
}
