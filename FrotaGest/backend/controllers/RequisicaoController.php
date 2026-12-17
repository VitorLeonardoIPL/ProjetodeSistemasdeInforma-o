<?php

namespace backend\controllers;

use common\models\atribuicao;
use common\models\GoogleCalendar;
use common\models\log_auditoria;
use common\models\requisicao;
use backend\models\RecusaForm;
use backend\models\RequisicaoSearch;
use Yii;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;

/**
 * No backoffice as requisicoes nao se criam nem editam, so se veem, aprovam ou recusam
 */
class RequisicaoController extends Controller
{
    /**
     * @inheritDoc
     */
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
                            'actions' => ['index', 'view'],
                            'roles' => ['verRequisicao'],
                        ],
                        [
                            'allow' => true,
                            'actions' => ['aprovar', 'sincronizar'],
                            'roles' => ['aprovarRequisicao'],
                        ],
                        [
                            'allow' => true,
                            'actions' => ['recusar'],
                            'roles' => ['recusarRequisicao'],
                        ],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all requisicao models.
     *
     * @return string
     */
    public function actionIndex()
    {
        //o searchModel trata dos filtros e devolve os dados para a tabela
        $searchModel = new RequisicaoSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single requisicao model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        //mostra o detalhe do registo com este id
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    //aprovar um pedido pendente e atribuir-lhe uma viatura
    public function actionAprovar($id)
    {
        //aprovar tambem atribui a viatura, por isso precisa das duas permissoes
        if (!Yii::$app->user->can('atribuirViatura')) {
            throw new ForbiddenHttpException('Nao tem permissao para atribuir viaturas.');
        }

        //ir buscar o pedido
        $requisicao = $this->findModel($id);

        //so se podem aprovar os pendentes
        if ($requisicao->estado != requisicao::ESTADO_PENDENTE) {
            Yii::$app->session->setFlash('error', 'Só se podem aprovar pedidos pendentes.');

            return $this->redirect(['index']);
        }

        $model = new atribuicao();

        //se veio do form, carregar os dados no modelo
        if ($this->request->isPost && $model->load($this->request->post())) {
            //o pedido, quem aprovou e quando nao vem do form
            $model->requisicao_id = $requisicao->id;
            $model->aprovada_por = Yii::$app->user->id;
            $model->data_atribuicao = date('Y-m-d H:i:s');

            //dados validos e gravados na BD, mudar o estado do pedido
            if ($model->save()) {
                $requisicao->estado = requisicao::ESTADO_APROVADA;
                $requisicao->save(false, ['estado']);
                //guardar no log quem aprovou e com que viatura
                log_auditoria::registar('Aprovou o pedido', 'requisicao', $requisicao->id, 'Viatura ' . $model->viatura->matricula);

                Yii::$app->session->setFlash('success', 'Pedido aprovado e viatura atribuída.');

                //criar o evento no calendario da viatura, se falhar o pedido fica aprovado na mesma
                $this->enviarParaCalendario($model);

                return $this->redirect(['index']);
            }
        }

        //mostrar o form com as viaturas livres
        return $this->render('aprovar', [
            'requisicao' => $requisicao,
            'model' => $model,
            'viaturas' => $requisicao->listaViaturasLivres(),
        ]);
    }

    //voltar a enviar para o calendario um pedido aprovado que falhou
    public function actionSincronizar($id)
    {
        $requisicao = $this->findModel($id);

        //so por POST (botao) e so aprovados com viatura e ainda sem evento
        if ($this->request->isPost && $requisicao->estado == requisicao::ESTADO_APROVADA
            && $requisicao->atribuicao && !$requisicao->atribuicao->evento_id) {
            if ($this->enviarParaCalendario($requisicao->atribuicao)) {
                Yii::$app->session->setFlash('success', 'Evento criado no calendário.');
            }
        }

        return $this->redirect(['view', 'id' => $requisicao->id]);
    }

    //cria o evento e guarda o id na atribuicao, devolve false se nao conseguir
    private function enviarParaCalendario($atribuicao)
    {
        try {
            $calendario = new GoogleCalendar();
            $atribuicao->evento_id = $calendario->criarEventoReserva($atribuicao, $atribuicao->viatura->calendar_id);
            $atribuicao->save(false, ['evento_id']);

            return true;
        } catch (\Exception $e) {
            Yii::error($e->getMessage(), __METHOD__);
            //fica no log a falha do servico externo
            log_auditoria::registar('Falha no Google Calendar', 'atribuicao', $atribuicao->id, $e->getMessage(), log_auditoria::NIVEL_ERRO);
            Yii::$app->session->setFlash('warning', 'Evento não criado no calendário: ' . $e->getMessage());

            return false;
        }
    }

    //recusar um pedido pendente, o motivo e obrigatorio
    public function actionRecusar($id)
    {
        //ir buscar o pedido
        $requisicao = $this->findModel($id);

        //so se podem recusar os pendentes
        if ($requisicao->estado != requisicao::ESTADO_PENDENTE) {
            Yii::$app->session->setFlash('error', 'Só se podem recusar pedidos pendentes.');

            return $this->redirect(['index']);
        }

        $model = new RecusaForm();

        //dados do form validos, mudar o estado e guardar o motivo
        if ($model->load($this->request->post()) && $model->validate()) {
            $requisicao->estado = requisicao::ESTADO_RECUSADA;
            $requisicao->motivo_recusa = $model->textoRecusa();
            //gravar so estes dois campos
            $requisicao->save(false, ['estado', 'motivo_recusa']);
            //guardar no log quem recusou e porque
            log_auditoria::registar('Recusou o pedido', 'requisicao', $requisicao->id, $requisicao->motivo_recusa);

            Yii::$app->session->setFlash('success', 'Pedido recusado.');

            return $this->redirect(['index']);
        }

        //mostrar o form
        return $this->render('recusar', [
            'requisicao' => $requisicao,
            'model' => $model,
        ]);
    }

    /**
     * Finds the requisicao model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return requisicao the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        //procura pelo id, se nao existir da erro 404
        if (($model = requisicao::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
