---
description: 枚举定义、重复值、多语言与缓存的常见问题解答。
---

# 常见问题

## 枚举相关

**Q：必须继承某个基类吗？**

不需要。只需在枚举中 `use Initearth\ThinkEnums\support\EnumEnhance`。需要类型约束时再实现 `EnhancedEnum`。

**Q：`hasValue('1')` 为什么是 `false`？**

backing value 严格区分类型。整数枚举 `UserType: int` 的 `1` 与字符串 `'1'` 不相等。需要保留值类型时可使用 `valueKey()` 与 `mapByValueKey()`。

**Q：两个 case 使用同一个 value 会怎样？**

按值解析会抛 `DuplicateValueException`，`try*` 系列返回 `null`。导出方法可用 `DuplicatePolicy` 显式选择策略：默认 `map()` / `options()` 为 `SKIP`，`labels()` / `toArray()` 为 `KEEP`，`toSelectArray()` 系列为 `THROW`。`fromValues()` 遇到歧义值时会保留此前已聚合的非法值信息。启动时建议调用 `assertUniqueValues()` 自检。

## 多语言相关

**Q：语言包键该写完整类名还是短类名？**

推荐完整类名，例如 `app\enum\UserType::class`。短类名仅在无命名冲突时作为兜底。

**Q：可以在没有 ThinkPHP 的项目里使用吗？**

不可以。本包定位为 ThinkPHP 8.1+ 专用包，`composer.json` 强制依赖 `topthink/framework ^8.1`；即使只使用解析、比较、导出 API，Composer 也会要求安装 ThinkPHP 组件。

**Q：切换语言后需要手动清缓存吗？**

不需要。描述缓存的指纹包含语言集、分组、类名与 case 名，切换语言集后会自然命中不同条目。

## 部署相关

**Q：文档站链接打不开？**

文档发布在站点根目录：`https://initearth.github.io/think-enums/`。若打开后是 404，请确认 GitHub Pages 的 Source 为 `gh-pages` 分支、`/ (root)` 目录。

**Q：服务发现后门面仍然不可用？**

请确认已执行 `php think service:discover`，并且 `EnumLabel` 调用发生在容器初始化之后。
