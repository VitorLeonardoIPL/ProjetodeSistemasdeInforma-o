<?php

namespace backend\controllers;

use backend\models\NotificacaoSearch;
use common\models\notificacao;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;

/**
 * Notificacoes do user que esta com login (cada um so ve as suas)
 */
class NotificacaoController extends Controller
{
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                //ver se o user tem permissao antes de entrar em cada action
                'access' => [
                    'class' => AccessControl::className(),
                    'rules' => [
                        [
                            'allow' => true,
                            'actions' => ['index', 'marcar-lidas'],
                            'roles' => ['verNotificacoes'],
                        ],
                    ],
                ],
                //marcar como lidas so por POST
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'marcar-lidas' => ['POST'],
                    ],
                ],
            ]
        );
    }

    public function actionIndex()
    {
        //o searchModel faz os filtros, so com as notificacoes deste user
        $searchModel = new NotificacaoSearch();
        $dataProvider = $searchModel->search($this->request->queryParams, Yii::$app->user->id);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    //marcar todas as notificacoes deste user como lidas
    public function actionMarcarLidas()
    {
        notificacao::updateAll(['lida' => 1], ['utilizador_id' => Yii::$app->user->id, 'lida' => 0]);

        return $this->redirect(['index']);
    }
}
