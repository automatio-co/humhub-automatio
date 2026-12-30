<?php

namespace humhub\modules\automatio\controllers;

use Automatio\AutomatioException;
use Automatio\Desk;
use humhub\components\Controller;
use humhub\modules\automatio\Module;
use humhub\modules\automatio\permissions\UseResearch;
use humhub\modules\content\models\Content;
use humhub\modules\post\models\Post;
use humhub\modules\post\permissions\CreatePost;
use humhub\modules\space\models\Membership;
use humhub\modules\space\models\Space;
use Yii;
use yii\web\Response;

/**
 * @property Module $module
 */
class ResearchController extends Controller
{
    /** @inheritdoc */
    protected function getAccessRules()
    {
        return [
            ['login'],
            ['permission' => UseResearch::class],
        ];
    }

    public function actionIndex()
    {
        return $this->render('index', [
            'hasKey' => $this->module->getApiKey() !== '',
            'spaces' => $this->spaces(),
        ]);
    }

    /** Answers the panel. The browser asks again every few seconds, no request waits for a task. */
    public function actionDesk(): Response
    {
        $this->forcePostRequest();
        $key = $this->module->getApiKey();
        if ($key === '') {
            return $this->asJson(['ok' => false, 'again' => false, 'message' => Yii::t('AutomatioModule.base', 'No Automatio API key is set.')]);
        }
        $desk = new Desk(
            $this->module->getClient(),
            $key,
            (string) Yii::$app->user->id,
            fn(string $title, string $html, string $markdown): array => $this->saveDraft($title, $markdown),
        );
        return $this->asJson($desk->handle((array) Yii::$app->request->post()));
    }

    /** Saves an answer as a draft post, which only its author sees until it is published. */
    private function saveDraft(string $title, string $markdown): array
    {
        $guid = (string) Yii::$app->request->headers->get('X-Automatio-Space', '');
        $container = $guid === '' ? Yii::$app->user->getIdentity() : ($this->spaces()[$guid] ?? null);
        if ($container === null) {
            throw new AutomatioException(Yii::t('AutomatioModule.base', 'You may not write in this space.'), 403);
        }
        $post = new Post($container, Content::VISIBILITY_PRIVATE);
        $post->message = $title === '' ? $markdown : '# ' . $title . "\n\n" . $markdown;
        $post->content->getStateService()->set(Content::STATE_DRAFT);
        if (!$post->save()) {
            throw new AutomatioException(Yii::t('AutomatioModule.base', 'The draft could not be saved.'), 422);
        }
        // Before 1.19 a draft has no page of its own. Its author sees it at the top of the stream.
        $url = version_compare(Yii::$app->version, '1.19', '<') ? $container->getUrl(true) : $post->content->getUrl(true);
        return ['url' => $url, 'message' => Yii::t('AutomatioModule.base', 'Saved as a draft post. Only you see it until you publish it.')];
    }

    /** @return array<string, Space> The spaces in which the person may write a post. */
    private function spaces(): array
    {
        $spaces = [];
        foreach (Membership::getUserSpaces(Yii::$app->user->id) as $space) {
            if ($space->status === Space::STATUS_ENABLED && $space->can(CreatePost::class)) {
                $spaces[$space->guid] = $space;
            }
        }
        return $spaces;
    }
}
