<?php

use humhub\modules\automatio\Events;
use humhub\modules\automatio\Module;
use humhub\widgets\TopMenu;

return [
    'id' => 'automatio',
    'class' => Module::class,
    'namespace' => 'humhub\modules\automatio',
    'events' => [
        ['class' => TopMenu::class, 'event' => TopMenu::EVENT_INIT, 'callback' => [Events::class, 'onTopMenuInit']],
    ],
];
