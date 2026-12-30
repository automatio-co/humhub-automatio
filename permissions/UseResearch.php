<?php

namespace humhub\modules\automatio\permissions;

use humhub\modules\admin\components\BaseAdminPermission;
use Yii;

/**
 * Each question spends credits of the Automatio account, so only administrators may ask at first.
 * They give the right to other groups under Administration > Users > Groups.
 */
class UseResearch extends BaseAdminPermission
{
    /** @inheritdoc */
    protected $id = 'use_automatio_research';

    /** @inheritdoc */
    protected $moduleId = 'automatio';

    /** @inheritdoc */
    public function getTitle()
    {
        return Yii::t('AutomatioModule.base', 'Research with Automatio');
    }

    /** @inheritdoc */
    public function getDescription()
    {
        return Yii::t('AutomatioModule.base', 'Can use the research page. Each question spends credits of your Automatio account.');
    }
}
