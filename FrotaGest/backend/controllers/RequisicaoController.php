<?php

namespace backend\controllers;

use common\models\atribuicao;
use common\models\requisicao;
use backend\models\RequisicaoSearch;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;

/**
 * No backoffice as requisicoes nao se criam nem editam, so se veem e aprovam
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
                            'actions' => ['aprovar'],
                            'roles' => ['aprovarRequisicao'],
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

            //transacao: ou grava a atribuicao e o estado, ou nao grava nada
            $transacao = Yii::$app->db->beginTransaction();
            try {
                //dados validos e gravados na BD, mudar o estado do pedido
                if ($model->save()) {
                    $requisicao->estado = requisicao::ESTADO_APROVADA;
                    $requisicao->save(false, ['estado']);
                    $transacao->commit();

                    Yii::$app->session->setFlash('success', 'Pedido aprovado e viatura atribuída.');

                    return $this->redirect(['index']);
                }
                $transacao->rollBack();
            } catch (\Throwable $e) {
                $transacao->rollBack();
                $model->addError('viatura_id', 'Não foi possível aprovar o pedido.');
            }
        }

        //mostrar o form com as viaturas livres
        return $this->render('aprovar', [
            'requisicao' => $requisicao,
            'model' => $model,
            'viaturas' => $requisicao->listaViaturasLivres(),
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
