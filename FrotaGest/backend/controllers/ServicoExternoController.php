<?php

namespace backend\controllers;

use backend\models\CalendarForm;
use common\models\GoogleCalendar;
use common\models\log_auditoria;
use common\models\servico_externo;
use Yii;
use yii\web\Controller;
use yii\web\UploadedFile;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;

/**
 * Servicos externos (Google Calendar): carregar as credenciais e testar a ligacao
 */
class ServicoExternoController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                //so entra quem tem a permissao gerirServicosExternos
                'access' => [
                    'class' => AccessControl::className(),
                    'rules' => [
                        [
                            'allow' => true,
                            'actions' => ['index', 'testar'],
                            'roles' => ['gerirServicosExternos'],
                        ],
                    ],
                ],
                //o testar so pode ser feito por POST
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'testar' => ['POST'],
                    ],
                ],
            ]
        );
    }

    //mostra o estado do Google Calendar e grava as credenciais novas
    public function actionIndex()
    {
        $model = new CalendarForm();

        if ($model->load($this->request->post())) {
            //ir buscar o ficheiro que veio do form
            $model->ficheiro = UploadedFile::getInstance($model, 'ficheiro');

            if ($model->validate() && $model->guardar()) {
                log_auditoria::registar('Atualizou as credenciais do Google Calendar', 'servico_externo');
                Yii::$app->session->setFlash('success', 'Credenciais guardadas. Testa a ligação.');

                return $this->redirect(['index']);
            }
        }

        return $this->render('index', [
            'model' => $model,
            'servico' => servico_externo::findOne(['nome' => servico_externo::NOME_CALENDAR]),
        ]);
    }

    //testar a ligacao ao Google e guardar se ficou ligado ou com falha
    public function actionTestar()
    {
        $servico = servico_externo::findOne(['nome' => servico_externo::NOME_CALENDAR]);
        //se ainda nao ha linha cria-se, o teste tambem funciona com as credenciais por defeito
        if ($servico === null) {
            $servico = new servico_externo();
            $servico->nome = servico_externo::NOME_CALENDAR;
        }

        try {
            (new GoogleCalendar())->testarLigacao();
            $servico->ativo = 1;
            Yii::$app->session->setFlash('success', 'Google Calendar: ligado.');
        } catch (\Exception $e) {
            $servico->ativo = 0;
            //fica no log a falha da ligacao
            log_auditoria::registar('Falha no Google Calendar', 'servico_externo', $servico->id, $e->getMessage(), log_auditoria::NIVEL_ERRO);
            Yii::$app->session->setFlash('error', 'Google Calendar: com falha. ' . $e->getMessage());
        }

        $servico->atualizado_por = Yii::$app->user->id;
        $servico->atualizado_em = date('Y-m-d H:i:s');
        $servico->save(false);

        return $this->redirect(['index']);
    }
}
