<?php

namespace humhub\modules\automatio\controllers;

use humhub\modules\admin\components\Controller;
use humhub\modules\automatio\models\SettingsForm;
use Yii;

class AdminController extends Controller
{
    public function actionIndex()
    {
        $form = new SettingsForm();
        if ($form->load(Yii::$app->request->post()) && $form->save()) {
            $this->view->saved();
            return $this->redirect(['index']);
        }
        return $this->render('index', ['model' => $form, 'module' => $this->module]);
    }
}
