<?php

namespace backend\controllers;

use backend\models\PermissaoForm;
use common\models\log_auditoria;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;

/**
 * Permissoes de cada role
 */
class PermissaoController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                //so entra quem tem a permissao gerirPermissoes (e o administrador)
                'access' => [
                    'class' => AccessControl::className(),
                    'rules' => [
                        [
                            'allow' => true,
                            'actions' => ['index', 'update'],
                            'roles' => ['gerirPermissoes'],
                        ],
                    ],
                ],
            ]
        );
    }

    //lista dos roles
    public function actionIndex()
    {
        return $this->render('index', [
            'roles' => Yii::$app->authManager->getRoles(),
        ]);
    }

    //editar as permissoes de um role
    public function actionUpdate($role)
    {
        //se o role nao existir da erro 404
        if (!Yii::$app->authManager->getRole($role)) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }

        $model = new PermissaoForm();
        $model->role = $role;

        //se veio do form, validar e gravar
        if ($model->load($this->request->post()) && $model->validate()) {
            $model->guardar();
            //fica registado no log quem mudou as permissoes
            log_auditoria::registar('Alterou as permissões', 'auth_item_child', null, 'Role ' . $role);
            Yii::$app->session->setFlash('success', 'Permissões guardadas.');

            return $this->redirect(['index']);
        }

        //ao abrir a pagina as caixas vem com o que o role ja tem
        if (!$this->request->isPost) {
            $model->carregarPermissoes();
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }
}
