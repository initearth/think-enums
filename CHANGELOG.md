# Changelog

## Unreleased

### Added

- `EnumEnhance::valueKey()` / `mapByValueKey()` / `toSelectArrayByValueKey()`：保留整数与字符串 backing value 的类型差异。
- `EnumI18n::load()` 改为 `protected` 钩子，可覆盖以接入 DB/Redis 等其它翻译源。
- CI 增加 `--prefer-lowest` 任务。

### Changed

- `src/Facade`、`src/Internal` 目录及对应命名空间改为小写 `src/facade`、`src/internal`；在大小写敏感的文件系统上，旧的大写引用需同步更新。
- `HttpStatusCode` 改为语义化 case 命名（如 `NOT_FOUND`），新增 `statusClass()` / `isSuccess()` / `isRedirect()` / `isClientError()` / `isServerError()`，并移除内置中文文案（默认回退格式化 case 名，翻译交由语言包）。
- `EnumI18n` 描述缓存与语言文件快照改为 LRU 淘汰，并限制快照数量，避免常驻进程内存无限增长。
- `DuplicateValueException` 改为继承 `\ValueError`，与其它非法值异常统一，可用 `catch (\ValueError)` 捕获。
- 语言包优先按完整类名匹配，未命中时回退短类名；分组名统一归一化后使用。
- `EnumI18n` 不再声明为 `final`；`HttpEnd` 仅在实例已创建时清理缓存。
- 重复值异常现在包含冲突的 case 名；`fromValues()` 的非法值信息包含值类型。

### Fixed

- 校验语言集与分组名路径段，拒绝包含路径分隔符的输入。
- 修复切换语言集测试可能污染全局状态的问题。
- 修复分组大小写不一致导致 `defaultMessages()` 缓存键冲突的问题。
