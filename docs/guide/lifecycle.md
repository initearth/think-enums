---
description: 了解 EnumI18n 的快照与描述缓存、LRU 上限及请求结束清理机制。
---

# 缓存与生命周期

`EnumI18n` 在首次读取语言文件时按语言集与分组建立快照，并缓存描述结果。

## 缓存上限

| 缓存项 | 上限 | 淘汰策略 |
| --- | --- | --- |
| 描述结果 | 默认 256 条（构造参数 `$maxEntries`） | LRU |
| 语言文件快照 | 默认 32 份（构造参数 `$maxSnapshots`） | LRU |

缓存按实例隔离，语言快照按 `langset|group` 索引。

## 请求结束清理

`EnumService` 监听 `HttpEnd`，仅在容器中确实创建过 `EnumI18n` 实例时触发清理：

```php
$this->app->make(EnumI18n::class)->clear();
```

`clear()` 同时清空描述缓存与语言文件快照。

## 常驻进程

队列、CLI、Swoole 等常驻进程不会收到 `HttpEnd`，需要在任务边界手动清理：

```php
use Initearth\ThinkEnums\i18n\EnumI18n;

final class ExportJob
{
    public function __construct(private EnumI18n $i18n)
    {
    }

    public function handle(): void
    {
        // 使用枚举描述...

        $this->i18n->clear();
    }
}
```

自行 `new EnumI18n(...)` 创建的实例不受服务管理，也需要自行清理。继承 `EnumI18n` 时，请把子类绑定到 `EnumI18n::class` 键，否则自动清理不会覆盖子类实例。
