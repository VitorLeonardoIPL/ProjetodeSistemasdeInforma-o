<?php

namespace backend\controllers;

use backend\models\UserForm;
use backend\models\UserSearch;
use common\models\User;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * Controlador dos utilizadores - criar, ver, editar e remover (soft delete)
 */
class UserController extends Controller
{
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                //aqui ve se o user tem permissao no RBAC antes de entrar em cada action
                'access' => [
                    'class' => AccessControl::className(),
                    'rules' => [
                        [
                            'allow' => true,
                            'actions' => ['index', 'view'],
                            'roles' => ['verUtilizador'],
                        ],
                        [
                            'allow' => true,
                            'actions' => ['create'],
                            'roles' => ['criarUtilizador'],
                        ],
                        [
                            'allow' => true,
                            'actions' => ['update'],
                            'roles' => ['editarUtilizador'],
                        ],
                        [
                            'allow' => true,
                            'actions' => ['delete'],
                            'roles' => ['eliminarUtilizador'],
                        ],
                    ],
                ],
                //o delete so pode ser feito por POST
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    public function actionIndex()
    {
        //o searchModel trata dos filtros e devolve os dados para a tabela
        $searchModel = new UserSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        //mostra o detalhe do registo com este id
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate()
    {
        //utilizador novo: o UserForm valida e grava
        $model = new UserForm();
        if ($model->load($this->request->post()) && ($user = $model->save())) {
            return $this->redirect(['view', 'id' => $user->id]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        //editar: o form ja vem preenchido com os dados do user
        $model = new UserForm($this->findModel($id));
        if ($model->load($this->request->post()) && ($user = $model->save())) {
            return $this->redirect(['view', 'id' => $user->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'id' => $id,
        ]);
    }

    //soft delete - a conta fica na BD, so muda o status
    public function actionDelete($id)
    {
        //nao deixa o user remover a propria conta, senao ficava sem acesso
        if ($id == Yii::$app->user->id) {
            Yii::$app->session->setFlash('error', 'Nao podes apagar a tua propria conta.');

            return $this->redirect(['index']);
        }
        $user = $this->findModel($id);
        $user->status = User::STATUS_DELETED;
        $user->save(false, ['status', 'updated_at']);

        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        //procura pelo id, se nao existir da erro 404
        if (($model = User::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
