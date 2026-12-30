<?php

/** Fills the HumHub of the browser test: a space for the editor, a space without them, and the right to research. */
class SeedController extends yii\console\Controller
{
    public function actionIndex(): void
    {
        $users = humhub\modules\user\models\User::find()->indexBy('username')->all();
        Yii::$app->user->setIdentity($users['admin']);
        foreach (['Heating team' => true, 'Board' => false] as $name => $open) {
            $space = new humhub\modules\space\models\Space(['name' => $name, 'description' => $name, 'visibility' => 0, 'join_policy' => 0]);
            $space->save() || exit(print_r($space->getErrors(), true));
            $open && $space->addMember($users['editor']->id);
        }
        $group = new humhub\modules\user\models\Group(['name' => 'Editors', 'description' => 'They may research']);
        $group->save() || exit(print_r($group->getErrors(), true));
        $group->addUser($users['editor']);
        $right = new humhub\modules\automatio\permissions\UseResearch();
        (new humhub\modules\user\components\PermissionManager())->setGroupState($group->id, $right, humhub\libs\BasePermission::STATE_ALLOW);
        echo "Seeded\n";
    }
}
