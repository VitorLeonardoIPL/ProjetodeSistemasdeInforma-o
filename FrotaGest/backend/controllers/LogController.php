<?php

namespace backend\controllers;

use backend\models\LogSearch;
use common\models\log_auditoria;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * Logs de auditoria e de erros, so dao para consultar
 */
class LogController extends Controller
{
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                //so quem tem a permissao verLogs (administrador)
                'access' => [
                    'class' => AccessControl::className(),
                    'rules' => [
                        [
                            'allow' => true,
                            'actions' => ['index', 'view'],
                            'roles' => ['verLogs'],
                        ],
                    ],
                ],
            ]
        );
    }

    public function actionIndex()
    {
        //o searchModel faz os filtros e devolve os dados para a tabela
        $searchModel = new LogSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        //enviar o registo com este id para a vista
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    protected function findModel($id)
    {
        //procurar pelo id, se nao existe da erro 404
        if (($model = log_auditoria::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('A página não existe.');
    }
}
