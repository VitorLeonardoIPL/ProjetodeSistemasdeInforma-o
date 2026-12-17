<?php

namespace backend\controllers;

use backend\models\UserForm;
use backend\models\UserSearch;
use common\models\log_auditoria;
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
                        [
                            'allow' => true,
                            'actions' => ['redefinir-password'],
                            'roles' => ['redefinirPassword'],
                        ],
                    ],
                ],
                //o delete so pode ser feito por POST
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                        'redefinir-password' => ['POST'],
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
            //fica no log quem criou a conta e com que role
            log_auditoria::registar('Criou o utilizador', 'user', $user->id, $user->username . ' (' . $model->role . ')');

            return $this->redirect(['view', 'id' => $user->id]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        //editar: o form ja vem preenchido com os dados do user
        $userAntes = $this->findModel($id);
        //guardar o estado antes de editar para saber se foi desativado ou reativado
        $statusAntes = $userAntes->status;
        $model = new UserForm($userAntes);
        if ($model->load($this->request->post()) && ($user = $model->save())) {
            //escolher o que fica escrito no log
            $acao = 'Editou o utilizador';
            if ($statusAntes == User::STATUS_ACTIVE && $user->status != User::STATUS_ACTIVE) {
                $acao = 'Desativou o utilizador';
            } elseif ($statusAntes != User::STATUS_ACTIVE && $user->status == User::STATUS_ACTIVE) {
                $acao = 'Reativou o utilizador';
            }
            log_auditoria::registar($acao, 'user', $user->id, $user->username . ' (' . $model->role . ')');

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
        //fica no log quem removeu a conta
        log_auditoria::registar('Removeu o utilizador', 'user', $user->id, $user->username);

        return $this->redirect(['index']);
    }

    //o administrador envia ao utilizador o email para redefinir a palavra-passe
    public function actionRedefinirPassword($id)
    {
        $user = $this->findModel($id);

        //so as contas ativas podem redefinir a palavra-passe
        if ($user->status != User::STATUS_ACTIVE) {
            Yii::$app->session->setFlash('error', 'Só se envia a redefinição a contas ativas.');

            return $this->redirect(['view', 'id' => $user->id]);
        }

        if ($user->enviarRedefinicaoPassword(Yii::$app->params['frontendUrl'])) {
            //fica no log quem pediu a redefinicao
            log_auditoria::registar('Enviou a redefinição da palavra-passe', 'user', $user->id, $user->username);
            Yii::$app->session->setFlash('success', 'Email de redefinição enviado para ' . $user->email . '.');
        } else {
            Yii::$app->session->setFlash('error', 'Não foi possível enviar o email.');
        }

        return $this->redirect(['view', 'id' => $user->id]);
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
