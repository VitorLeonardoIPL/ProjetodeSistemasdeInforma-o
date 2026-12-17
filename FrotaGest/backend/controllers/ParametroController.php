<?php

namespace backend\controllers;

use backend\models\ParametroForm;
use common\models\log_auditoria;
use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;

/**
 * Parametros gerais do sistema (so o administrador)
 */
class ParametroController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                //so entra quem tem a permissao configurarParametros
                'access' => [
                    'class' => AccessControl::className(),
                    'rules' => [
                        [
                            'allow' => true,
                            'actions' => ['index'],
                            'roles' => ['configurarParametros'],
                        ],
                    ],
                ],
            ]
        );
    }

    //mostra os parametros e grava quando o form e enviado
    public function actionIndex()
    {
        $model = new ParametroForm();

        //se veio do form, validar e gravar
        if ($model->load($this->request->post()) && $model->validate()) {
            $mudancas = $model->guardar();

            //so fica no log se mudou alguma coisa
            if ($mudancas != '') {
                log_auditoria::registar('Alterou os parâmetros', 'parametro', null, substr($mudancas, 0, 255));
            }
            Yii::$app->session->setFlash('success', 'Parâmetros guardados.');

            return $this->redirect(['index']);
        }

        //ao abrir a pagina o form vem com os valores que estao na BD
        if (!$this->request->isPost) {
            $model->carregar();
        }

        return $this->render('index', [
            'model' => $model,
        ]);
    }
}
