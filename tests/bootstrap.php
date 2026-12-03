<?php

declare(strict_types=1);

use think\App;
use think\Container;
use think\Lang;

require __DIR__ . '/../vendor/autoload.php';

$app = new App(dirname(__DIR__));
$lang = new Lang($app);
$lang->setLangSet('zh-cn');

Container::getInstance()->instance('lang', $lang);
