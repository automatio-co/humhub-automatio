<?php

use humhub\helpers\Html;
use humhub\widgets\form\ActiveForm;
use yii\helpers\Url;

/**
 * @var $this \humhub\components\View
 * @var $model \humhub\modules\automatio\models\SettingsForm
 * @var $module \humhub\modules\automatio\Module
 */

$t = static fn(string $text): string => Yii::t('AutomatioModule.base', $text);
$fixed = trim((string) $module->apiKey) !== '';
$saved = $module->getApiKey() !== '';
?>
<div class="panel panel-default">
    <div class="panel-heading"><?= $t('<strong>Automatio</strong> Research') ?></div>
    <div class="panel-body">
        <p>
            <?= $t('Make an API key on the page Integrations of your Automatio account, switch on agent runs for it and give it a credit limit.') ?>
            <?= Html::a('automatio.ai/integrations', 'https://automatio.ai/integrations?tab=api-keys', ['target' => '_blank', 'rel' => 'noopener']) ?>
        </p>
        <?php if ($fixed): ?>
            <div class="alert alert-info"><?= $t('The key is set in the configuration file of this network.') ?></div>
        <?php else: ?>
            <?php $form = ActiveForm::begin(['id' => 'automatio-settings', 'acknowledge' => true]); ?>
            <?= $form->field($model, 'apiKey')->textInput([
                'value' => '',
                'autocomplete' => 'off',
                'spellcheck' => 'false',
                'style' => '-webkit-text-security: disc',
                'placeholder' => $saved ? $t('A key is saved. Enter a new one to replace it.') : '',
            ]) ?>
            <?php if ($saved): ?>
                <?= $form->field($model, 'removeKey')->checkbox() ?>
            <?php endif; ?>
            <?= Html::submitButton($t('Save'), ['class' => 'btn btn-primary', 'data-ui-loader' => '']) ?>
            <?php ActiveForm::end(); ?>
        <?php endif; ?>
        <hr>
        <p>
            <?= $t('Administrators may use the research page. You give the right to other groups in their permissions:') ?>
            <?= Html::a($t('Groups'), Url::to(['/admin/group'])) ?>
        </p>
    </div>
</div>
