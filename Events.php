<?php

namespace humhub\modules\automatio;

use humhub\helpers\ControllerHelper;
use humhub\modules\automatio\permissions\UseResearch;
use humhub\modules\ui\menu\MenuLink;
use humhub\widgets\TopMenu;
use Yii;

class Events
{
    public static function onTopMenuInit($event): void
    {
        if (Yii::$app->user->isGuest || !Yii::$app->user->can(UseResearch::class)) {
            return;
        }
        /** @var TopMenu $menu */
        $menu = $event->sender;
        $menu->addEntry(new MenuLink([
            'id' => 'automatio-research',
            'label' => Yii::t('AutomatioModule.base', 'Research'),
            'url' => ['/automatio/research'],
            'icon' => 'binoculars',
            'sortOrder' => 600,
            'isActive' => ControllerHelper::isActivePath('automatio', 'research'),
        ]));
    }
}
