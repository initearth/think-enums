<?php

declare(strict_types=1);

namespace app\controller;

use app\enum\UserType;
use Initearth\ThinkEnums\i18n\EnumI18n;
use think\Request;

final class UserController
{
    public function __construct(private EnumI18n $i18n)
    {
    }

    public function index()
    {
        return json([
            'label'   => UserType::ADMINISTRATOR->label($this->i18n),
            'labels'  => UserType::labels($this->i18n),
            'options' => UserType::options($this->i18n),
            'select'  => UserType::toSelectArray($this->i18n),
        ]);
    }

    public function show(Request $request)
    {
        $type = strtoupper((string) $request->param('type', 'ADMINISTRATOR'));
        $case = UserType::tryResolve($type) ?? UserType::ADMINISTRATOR;

        return json([
            'input' => $type,
            'name'  => $case->name,
            'value' => $case->value,
            'label' => $case->label($this->i18n),
        ]);
    }
}
