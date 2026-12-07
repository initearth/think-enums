---
title: 版本说明
description: think-enums 各版本的变更记录与升级提示。
---

# 版本说明

> 内容来自仓库根目录 [CHANGELOG.md](https://github.com/initearth/think-enums/blob/main/CHANGELOG.md)，请勿直接编辑本页。

本项目所有重要变更都会记录于此。格式遵循 [Keep a Changelog](https://keepachangelog.com/zh-CN/1.1.0/)，版本遵循 [Semantic Versioning](https://semver.org/lang/zh-CN/)。

## [Unreleased]

## [2.0.0] - 2026-12-07

### Added

- `Initearth\ThinkEnums\contract\EnumLabeler`：由 `EnumI18n` 直接实现，统一以 `tryLabel()` 返回真实配置文案。

### Changed

- `EnumI18n` 拆分为 `TranslationSource`、`SnapshotStore`、`LabelCache`、`LabelResolver` 与 `DiagnosticSink` 五个内部协作者；`label()` 与 `tryLabel()` 共用可缓存 `null` 的结果缓存。

### Removed

- **破坏性**：删除 `ResolveMode` 枚举以及 `EnumEnhance::resolve()`/`tryResolve()` 的模式参数；解析统一为 name 优先、value 次之。
- **破坏性**：删除 `EnumEnhance::guess()`/`tryGuess()`、`mapStrict()`、`optionsStrict()`；分别改用 `resolve()`/`tryResolve()` 与 `DuplicatePolicy::THROW`。
- **破坏性**：移除未实现 `EnhancedEnum` 时的鸭子探测；自定义分组与内置文案必须显式实现契约。
- **破坏性**：移除 `EnumI18n::langset()`；下游不再需要基于实例语言集自建缓存。
- **破坏性**：删除仅用于测试的 `EnumService::setDebugListener()` 及配套调试计数；`HttpEnd` 清理行为保持不变。

## [1.4.0] - 2026-12-07

### Added

- `EnumI18n::langset(): string`：返回当前语言集，供下游基于本实例做结果缓存时构造完整缓存键，避免切换语言后命中旧语言文案。

### Fixed

- `tools/check-coverage.php` 改为读取 `<project>` 直接子节点的项目级 `<metrics>`：此前取首个 `<metrics>` 实际读到单个类的指标，项目整体覆盖率即使跌到 20% 门禁也会通过；测试夹具同步改为真实 Clover 结构（类级/文件级在前、项目级在最后）。

### Changed

- CI 的 `CHANGELOG.md` 更新检查由「本次 PR 修改过该文件即放行」升级为「`Unreleased` 段落相对合并基点确有变更且非空」：仅修改历史段落不再放行，完全没动 `CHANGELOG.md` 的 PR 会被明确拒绝。
- 新增 `skip-changelog` 标签：纯代码或配置改动无需补充 `Unreleased` 条目时，由维护者打此标签放行。

## [1.3.0] - 2026-12-06

### Added

- `EnumI18n::tryLabel()`：仅在语言包或枚举内置文案命中时返回文案，纯 case 名回退返回 `null`，且不受严格缺文案模式影响，供下游区分「已配置文案」与「仅靠 case 名回退」。
- `HttpStatusCode::MESSAGES` 常量与 `HttpStatusCode::defaultMessages()`：内置常用 HTTP 状态码的中文文案，按 case name 索引，语言包按 case 名覆盖即可实现多语言。
- 覆盖测试：内置文案内容与 case 名回退值相同时 `tryLabel()` 仍返回文案，锁定下游响应类库依赖的契约。

### Changed

- `HttpStatusCode` 由「不内置文案」改为「内置常用状态码中文文案」：未在语言包中覆盖的 case，`label()` 返回内置文案而非格式化后的 case 名（如 `NOT_FOUND` 由 `Not Found` 变为 `请求的资源不存在`）；其余 case 行为不变。需要其它语言时在语言包中按 case 名覆盖。

## [1.2.0] - 2026-12-06

> 1.1.0 未发布（无 tag、无发行记录），版本号由 1.0.0 直接递增至 1.2.0。

### Added

- 覆盖测试：空分组回退、内置文案大小写与非法返回、非法语言条目、`maxSnapshots` 校验、零 case 枚举、空列表比较、标记接口与顶层 `lang_path`。
- `tests/fixtures/` 新增 `EmptyGroupEnum`、`ZeroCaseEnum`、`InvalidDefaultMessageEnum`、`NonArrayDefaultMessageEnum` 夹具。
- `tests/TestCase.php` 测试基类，集中提供 ThinkPHP 语言实例与 `EnumI18n` 构造入口。
- `cs-fix` / `cs-check` composer 脚本别名，对齐官方扩展包工程范式。
- 文档站轻量搜索索引、小节锚点索引、结果排序、高亮与键盘导航。
- 搜索索引锚点一致性检查，确保索引中的锚点都能解析到构建产物中的唯一元素。
- Markdown PHP 代码块语法检查，支持 `<!-- no-lint -->` 跳过标记。
- API 文档签名、默认值与枚举成员漂移检查。
- Dependabot 依赖更新配置与构建产物 gzip 体积预算。
- 根目录 `CHANGELOG.md`，并同步生成文档站版本说明。
- Clover 覆盖率阈值守卫（80%）与独立 CI coverage job。
- 架构边界守卫：禁止生产代码引用测试夹具、限制 internal API 消费者，并要求公开类型与 API 文档同步。
- 搜索索引覆盖检查，确保构建页面与可索引小节都进入索引。
- 公开 API 单一事实源，README 与 API 首页表格由清单生成并校验。
- 多维覆盖率守卫，支持语句、方法与条件阈值，并在 CI 上传覆盖率报告。
- 搜索索引 manifest，显式记录 `entries` 与 `skipped`，覆盖检查基于清单验证构建产物。
- 搜索索引 manifest 的 gzip 与结构预算检查，防止清单体积或字段形态回归。
- 依赖安全门禁，CI 运行 `composer audit` 与 `npm audit` 高危检查。
- 文档交互回归测试，覆盖主题、弹层、搜索、导航、复制与 TOC 行为。
- layui 弹层分支测试，覆盖搜索与设置弹层的创建、焦点约束和交互关闭。
- `src/` 依赖方向守卫，约束公开层之间的引用边。
- 示例可执行烟测，运行可独立执行的示例并检查其余文件的跳过理由。
- `coverage:calibrate` 工具，从 Clover 报告生成带安全裕度的阈值建议。
- 示例烟测分类完整性检查，所有示例 PHP 文件必须显式归类并执行或说明跳过原因。
- `EnumEnhance::mapStrict()` / `optionsStrict()`：遇到重复 backing value 时抛异常，作为静默跳过版本的严格替代。
- `EnumI18n` 构造参数 `$maxEntries`、`$maxSnapshots` 与 `$missingLabelMode`，支持自定义缓存上限与严格缺文案模式。
- npm 统一 `test` 入口、文档页面 description 元数据守卫与 SFC props 契约测试。
- `tools/validate-version.php`：发布流程与 changelog 工具共用的版本号校验入口。
- `theme/utils/sidebar.js`：侧栏图标、展开与高亮判断的共享纯函数。
- `ThinkEnumsException` 标记接口、`MissingLabelException` 与 `InvalidTranslationEntryException`。
- `EnumI18n::setInvalidEntryListener()`：可选上报非法翻译条目并按需抛异常。
- `DuplicatePolicy` 枚举（`SKIP` / `KEEP` / `THROW`），统一导出方法的重复值处理。
- 文档站公开图片与内联主题脚本的体积预算，以及 OG 图片尺寸元数据。
- `guess` / `tryGuess` / `resolve` / `tryResolve` 的解析等价性矩阵测试。
- `EnumService::setDebugListener()`：可选观察 langPath 解析与缓存清理次数。
- Issue 与 PR 模板，补充贡献检查清单及发布标签说明。

### Changed

- 分组归一化收敛到 `EnumI18n` 单一实现，修复 `case->label()` 与 `$i18n->label()` 在空 `defaultGroup()` 下行为分叉。
- `defaultMessages()` 的 case 键改为大小写不敏感（精确匹配优先），与语言包规则一致。
- 顶层 `lang_path` 配置改为从完整配置读取，修复字符串值触发 `Config::pull(): array` 类型错误的问题。
- `EnumIndex` 预计算值唯一 case，消除 `map()` / `options()` 每次调用的重复遍历。
- 移除 `tryFromName()` / `tryFromValue()` 中与索引构建重复的 `assertSupported()` 校验。
- 修正 `docs/api/types.md` 对 `ThinkEnumsException` 覆盖范围的声明，明确原生异常不在其中。
- `ExamplesTest` 移入 integration 测试套件。
- PHPUnit 本地配置改为 `phpunit.xml.dist`，并拆分 core / integration 测试套件。
- `ext-mbstring` 提升为显式运行时依赖，避免隐式依赖未声明扩展。
- `.gitattributes` 扩展 export-ignore 范围，过滤开发工具与本地配置文件。
- README 补充"安装不等于启用"声明、手动启用指引与常见问题。
- 文档站改为 MyTSA / layui 后台风格布局、配色与移动端抽屉。
- CI 统一通过 `composer check` 运行 PHP 质量检查；PHPStan 提升到 level 8。
- 搜索结果状态文案集中为可测试函数，移动端抽屉打开时背景进入 `inert` 状态。
- 文档结构与维护说明同步到当前仓库布局。
- 左侧菜单一级项不再显示 hover 反馈，hover 效果转移到二级及以下菜单。
- `EnumService` 生命周期方法纳入 API 文档漂移检查。
- API 文档检查目标改为从公开 API 清单派生，避免多处手工维护类型列表。
- 文档正文底部的阅读反馈与上一篇/下一篇导航拆分为独立卡片。
- 文档主题 `Layout.vue` 拆分为 composables 与独立组件，只保留编排职责。
- `custom.css` 按职责拆分为 `theme/styles/` 下的多个样式文件，由聚合入口保持原有顺序。
- CI coverage job 在 Job Summary 输出非阻断的覆盖率校准建议，便于实测后更新阈值。
- 默认语言分组比较改为大小写不敏感，`ENUMS` 与 `enums` 解析一致。
- case 名回退格式化改用 `mb_convert_case(..., MB_CASE_TITLE, 'UTF-8')`，支持非 ASCII 名称。
- CI checkout 统一完整历史；发布流程先校验版本与质量门禁再打 tag；Dependabot PR 自动获得 `skip-changelog` 标签。
- 文档站 `siteUrl` 支持 `VITEPRESS_SITE_URL` 覆盖；dev 模式搜索索引随 Markdown 变更失效；搜索状态显示实际总数。
- PHPStan 不再排除 `tests/EnumEnhanceTest.php`；PHPUnit 对 deprecation / notice 失败。
- 文档站 Node 要求提升到 `^20.19.0 || ^22.13.0 || >=24`，与 ESLint 10 / happy-dom 21 一致。
- npm audit 白名单增加 `reviewedAt` 的时间合理性校验；首页链接改用共享 `useDocsLinks()`。
- 文档 CI 覆盖 Node 20.19 / 22.13 / 24；发布流程在打 tag 前增加 `npm run check`。
- `EnumI18n` 严格缺文案模式改为抛 `MissingLabelException`。
- `guess()` 与 `resolve(AUTO)` 共用失败路径与异常文案。
- 导出方法新增带兼容默认值的 `$policy` 参数；`mapStrict()` / `optionsStrict()` 等价于 `THROW` 策略。
- `fromValues()` 遇到歧义值时保留此前已聚合的非法值信息。
- PHPStan 开启 PHPDoc 类型严格校验；level 9 评估后仍保持 level 8。
- npm audit CI 启用 `--strict-warnings`，汇总状态区分 `OK` 与 `OK-with-warnings`。
- `useOverlayLayer` 改为实例级活动层状态，全局关闭会清理所有实例；同名弹层不再跨实例串扰。

### Fixed

- 修复主题初始化、移动端布局、弹窗焦点、复制按钮可访问性与侧栏菜单状态问题。
- 补齐枚举描述缓存、语言快照 LRU、歧义值 `tryResolve()` / `hasValue()` 等行为测试。
- 修正 `fromValues()` 的 PHPDoc，使其与实际只接受 `int|string` 的行为一致。
- 修正 npm 安全门禁，改为审计开发依赖并按公告 ID 管理已复核的不可修复项。
- 修复 `setAppPath()` 未带尾部分隔符时默认语言路径被拼错的问题。
- 修复 `Layout.vue` 未从导航 composable 解构 `expandedGroups` 导致侧栏分组无法折叠的问题。
- 修正 README、examples 与维护文档中关于扩展依赖、语言目录、示例 case 和 CHANGELOG 维护方式的表述。
- 发布工具拒绝重复版本；API 文档检查器正确处理转义引号前的偶数个反斜杠。
- 移除 CI workflow 中重复的 `with:` 映射键；搜索状态在关键字模式下改为显示命中数，零匹配显示正确提示。
- 移动端抽屉关闭时延迟恢复焦点，避免触发按钮仍处于 `inert` 而被忽略。
- `EnumIndex::clear()` / `clearAll()` 同步清理 `defaultGroups` 缓存。
- 文档元数据守卫兼容 CRLF；README 补全 `composer check` 步骤；搜索快捷键提示包含 `Cmd+K`。
- 补充重复版本、`resolve(NAME)` 非法字符串、数字字符串 `guess()` 与覆盖率参数解析边界测试。
- 自定义 `load()` 返回的原始大小写键现在与语言文件一样被统一归一化，避免自定义翻译源静默失效。

## [1.0.0] - 2026-12-04

### Added

- 初始发布：面向 ThinkPHP 8.1+ 的枚举增强与多语言描述能力。
- `EnumEnhance` trait、`EnhancedEnum` 契约、`EnumI18n`、`EnumLabel` 门面、`EnumService`、`ResolveMode`、`HttpStatusCode` 与 `DuplicateValueException`。
- VitePress 文档站与可复制的 `examples/` 示例。

[Unreleased]: https://github.com/initearth/think-enums/compare/v2.0.0...HEAD
[1.3.0]: https://github.com/initearth/think-enums/releases/tag/v1.3.0
[1.2.0]: https://github.com/initearth/think-enums/releases/tag/1.2.0
[1.0.0]: https://github.com/initearth/think-enums/releases/tag/v1.0.0
[1.4.0]: https://github.com/initearth/think-enums/releases/tag/v1.4.0
[2.0.0]: https://github.com/initearth/think-enums/releases/tag/v2.0.0
