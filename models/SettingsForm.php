<?php

namespace humhub\modules\automatio\models;

use Automatio\AutomatioException;
use humhub\modules\automatio\Module;
use Yii;
use yii\base\Model;

class SettingsForm extends Model
{
    /** @var string A new key. The saved one is never shown. */
    public $apiKey = '';

    /** @var bool */
    public $removeKey = false;

    public function rules(): array
    {
        return [
            [['apiKey'], 'trim'],
            [['apiKey'], 'string', 'max' => 200],
            [['removeKey'], 'boolean'],
            [['apiKey'], 'checkKey'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'apiKey' => Yii::t('AutomatioModule.base', 'API key'),
            'removeKey' => Yii::t('AutomatioModule.base', 'Remove the saved key'),
        ];
    }

    /** Asks Automatio whether it knows the key. Only a clear no stops the saving. */
    public function checkKey(): void
    {
        if ($this->apiKey === '') {
            return;
        }
        try {
            (new \Automatio\Client($this->apiKey, null, 'humhub'))->key();
        } catch (AutomatioException $e) {
            if ($e->wasRefused()) {
                $this->addError('apiKey', $e->getMessage());
            }
        }
    }

    public function save(): bool
    {
        if (!$this->validate()) {
            return false;
        }
        /** @var Module $module */
        $module = Yii::$app->getModule('automatio');
        if ($this->apiKey !== '') {
            $module->settings->set('apiKey', $this->apiKey);
        } elseif ($this->removeKey) {
            $module->settings->delete('apiKey');
        }
        return true;
    }
}
