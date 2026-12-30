<?php

namespace humhub\modules\automatio;

use Automatio\Client;
use humhub\modules\automatio\permissions\UseResearch;
use Yii;
use yii\helpers\Url;

require_once __DIR__ . '/lib/autoload.php';

class Module extends \humhub\components\Module
{
    /** @inheritdoc */
    public $resourcesPath = 'resources';

    /**
     * @var string|null The API key, when it is set in protected/config/common.php instead of the settings page.
     */
    public $apiKey;

    public function getName(): string
    {
        return Yii::t('AutomatioModule.base', 'Automatio Research');
    }

    public function getDescription(): string
    {
        return Yii::t('AutomatioModule.base', 'Research a question, draft or check a text and read a public page, with the sources.');
    }

    public function getConfigUrl(): string
    {
        return Url::to(['/automatio/admin']);
    }

    /** @inheritdoc */
    public function getPermissions($contentContainer = null)
    {
        return $contentContainer === null ? [new UseResearch()] : [];
    }

    public function getApiKey(): string
    {
        return trim((string) ($this->apiKey ?: $this->settings->get('apiKey')));
    }

    public function getClient(): Client
    {
        return new Client($this->getApiKey(), null, 'humhub');
    }
}
