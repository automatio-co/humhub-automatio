<?php

namespace humhub\modules\automatio\assets;

use humhub\components\assets\AssetBundle;

class ResearchAsset extends AssetBundle
{
    public $sourcePath = '@automatio/resources';

    public $css = ['css/desk.css', 'css/research.css'];

    public $js = ['js/desk.js', 'js/humhub.automatio.js'];
}
