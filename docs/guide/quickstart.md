---
description: 用 ThinkPHP 8 项目演示定义枚举、配置语言包与注入描述服务。
---

# 快速开始

下面用 ThinkPHP 8.1 项目结构演示：定义枚举、配置语言包、注入描述服务。

## 1. 定义枚举

`app/enum/UserType.php`：

```php
<?php

namespace app\enum;

use Initearth\ThinkEnums\contract\EnhancedEnum;
use Initearth\ThinkEnums\support\EnumEnhance;

enum UserType: int implements EnhancedEnum
{
    use EnumEnhance;

    case ADMINISTRATOR = 0;
    case MODERATOR = 1;
}
```

## 2. 配置语言包

`lang/zh-cn/enums.php`：

```php
<?php

use app\enum\UserType;

return [
    UserType::class => [
        'ADMINISTRATOR' => '管理员',
        'MODERATOR'     => '主持人',
    ],
];
```

`lang/en/enums.php`：

```php
<?php

use app\enum\UserType;

return [
    UserType::class => [
        'ADMINISTRATOR' => 'Administrator',
        'MODERATOR'     => 'Moderator',
    ],
];
```

完整类名优先，短类名 `UserType` 也可作为兜底键。

## 3. 控制器注入

`app/controller/UserController.php`：

```php
<?php

namespace app\controller;

use app\enum\UserType;
use Initearth\ThinkEnums\i18n\EnumI18n;

final class UserController
{
    public function __construct(private EnumI18n $i18n)
    {
    }

    public function index()
    {
        return json([
            'label'   => UserType::ADMINISTRATOR->label($this->i18n),
            'options' => UserType::options($this->i18n),
        ]);
    }
}
```

`route/app.php`：

```php
<?php

use think\facade\Route;

Route::get('users', 'UserController/index');
```

访问 `/users` 将得到类似输出：

```json
{
  "label": "管理员",
  "options": [
    { "label": "管理员", "value": 0 },
    { "label": "主持人", "value": 1 }
  ]
}
```

::: tip 切换语言
ThinkPHP 的 `?lang=en`、请求头、Cookie 等语言侦测机制继续有效，无需额外配置。
:::

## 完整示例

仓库中的 `examples/` 目录包含上述文件及静态门面、自定义语言路径、队列清理示例，详见 [示例说明](https://github.com/initearth/think-enums/tree/main/examples)。
