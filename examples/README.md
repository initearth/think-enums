# ThinkPHP 8.1 示例

本目录位于仓库 `examples/`。示例可直接复制到消费方项目，**不参与 Composer 自动加载，也不属于测试套件**。

文件与 ThinkPHP 项目路径的对应关系：

| 示例文件 | 复制到项目中的位置 | 作用 |
| --- | --- | --- |
| `UserType.php` | `app/enum/UserType.php` | 定义枚举并实现 `EnhancedEnum` |
| `lang/zh-cn/enums.php` | `lang/zh-cn/enums.php` | 中文语言包 |
| `lang/en/enums.php` | `lang/en/enums.php` | 英文语言包 |
| `controller/UserController.php` | `app/controller/UserController.php` | 构造函数注入 `EnumI18n`，返回描述和选项 |
| `route/app.php` | `route/app.php` | 注册 `/users` 与 `/users/show?type=MODERATOR` |
| `LabelService.php` | `app/service/LabelService.php` | 静态门面 `EnumLabel` 用法 |
| `CustomEnumService.php` | `app/service/CustomEnumService.php` | 自定义语言目录时重新绑定 `EnumI18n` |
| `QueueJob.php` | `app/job/QueueJob.php` | 队列/CLI 常驻任务结束时清理缓存 |

接入步骤：

```shell
composer require initearth/think-enums
php think service:discover
```

复制上述文件后访问：

- `/users`：返回单个描述、全部描述、前端选项和 select 映射
- `/users/show?type=MODERATOR`：按 name 解析枚举并返回描述
- `/users?lang=en` 或切换请求语言集：使用英文语言包

`CustomEnumService.php` 与 `QueueJob.php` 是可选示例，只在自定义语言路径或常驻进程场景下需要。若继承 `EnumI18n`，请把子类绑定到 `EnumI18n::class`，否则自动清理不会覆盖子类实例。
