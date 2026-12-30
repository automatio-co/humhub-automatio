<?php

use humhub\helpers\Html;
use humhub\modules\automatio\assets\ResearchAsset;
use yii\helpers\Json;
use yii\helpers\Url;

/**
 * @var $this \humhub\components\View
 * @var $hasKey bool
 * @var $spaces \humhub\modules\space\models\Space[]
 */

$t = static fn(string $text): string => Yii::t('AutomatioModule.base', $text);
$this->pageTitle = $t('Research');

if ($hasKey) {
    ResearchAsset::register($this);
}

$labels = [
    'research' => $t('Research a question'),
    'draft' => $t('Write a draft'),
    'check' => $t('Check a text'),
    'read' => $t('Read a page'),
    'researchHint' => $t('What do you want to know? Name everything the agent needs, it does not see your network.'),
    'draftHint' => $t('What should the post be about, and for whom?'),
    'checkHint' => $t('Paste the text whose statements should be checked.'),
    'start' => $t('Start'),
    'working' => $t('The agent is working. This can take a few minutes. You can leave this page and come back.'),
    'starting' => $t('Starting'),
    'reading' => $t('Reading the page'),
    'lost' => $t('The connection was lost. The task keeps running.'),
    'again' => $t('Try again'),
    'copy' => $t('Copy'),
    'copied' => $t('Copied'),
    'save' => $t('Save as draft post'),
    'saving' => $t('Saving'),
    'open' => $t('Open the draft'),
    'fresh' => $t('New question'),
    'credits' => $t('credits spent'),
    'note' => $t('An AI wrote this. Check the sources before you publish it.'),
];
?>
<div class="container">
    <div class="panel panel-default automatio-research">
        <div class="panel-heading"><?= $t('<strong>Research</strong> with Automatio') ?></div>
        <div class="panel-body">
            <?php if ($hasKey): ?>
                <p><?= $t('The agent searches the web, opens public pages and answers with its sources.') ?></p>
                <?= Html::tag('div', '', [
                    'data-automatio-desk' => '1',
                    'data-draft' => '1',
                    'data-url' => Url::to(['/automatio/research/desk']),
                    'data-fields' => Json::encode([Yii::$app->request->csrfParam => Yii::$app->request->getCsrfToken()]),
                    'data-labels' => Json::encode($labels),
                ]) ?>
                <div class="automatio-place">
                    <label for="automatio-space"><?= $t('Save drafts in') ?></label>
                    <select id="automatio-space" class="form-control form-select">
                        <option value=""><?= $t('My profile') ?></option>
                        <?php foreach ($spaces as $guid => $space): ?>
                            <option value="<?= Html::encode($guid) ?>"><?= Html::encode($space->getDisplayName()) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <p class="text-body-secondary mt-3"><?= $t('Only the text in the form goes to automatio.ai, nothing else from this network.') ?></p>
            <?php else: ?>
                <div class="alert alert-warning"><?= $t('No Automatio API key is set. An administrator enters it on the settings page of this module.') ?></div>
            <?php endif; ?>
        </div>
    </div>
</div>
