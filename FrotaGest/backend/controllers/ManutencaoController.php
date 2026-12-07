<?php

namespace backend\controllers;

use common\models\manutencao;
use common\models\viatura;
use backend\models\ManutencaoSearch;
use backend\models\ViaturaSearch;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;

/**
 * Intervencoes de manutencao das viaturas
 */
class ManutencaoController extends Controller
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
                            'actions' => ['index', 'historico', 'view'],
                            'roles' => ['verHistoricoManutencoes'],
                        ],
                        [
                            'allow' => true,
                            'actions' => ['create'],
                            'roles' => ['registarManutencao'],
                        ],
                        [
                            'allow' => true,
                            'actions' => ['update'],
                            'roles' => ['editarManutencao'],
                        ],
                        [
                            'allow' => true,
                            'actions' => ['concluir'],
                            'roles' => ['concluirManutencao'],
                        ],
                    ],
                ],
                //o concluir so pode ser feito por POST
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'concluir' => ['POST'],
                    ],
                ],
            ]
        );
    }

    //lista das viaturas, para depois abrir o historico de cada uma
    public function actionIndex()
    {
        //usa o mesmo searchModel das viaturas
        $searchModel = new ViaturaSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    //historico das intervencoes de uma viatura
    public function actionHistorico($viatura_id)
    {
        $viatura = $this->findViatura($viatura_id);

        $searchModel = new ManutencaoSearch();
        $dataProvider = $searchModel->search($this->request->queryParams, $viatura->id);

        return $this->render('historico', [
            'viatura' => $viatura,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    //detalhe de uma intervencao
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    //registar uma intervencao nova, a viatura fica em manutencao
    public function actionCreate($viatura_id = null)
    {
        $model = new manutencao();

        //se veio do form, carregar os dados no modelo
        if ($this->request->isPost && $model->load($this->request->post())) {
            //o tecnico e o estado nao vem do form
            $model->tecnico_id = Yii::$app->user->id;
            $model->estado = manutencao::ESTADO_EM_CURSO;

            //dados validos e gravados, a viatura passa a em manutencao
            if ($model->save()) {
                $viatura = $model->viatura;
                $viatura->estado = viatura::ESTADO_MANUTENCAO;
                $viatura->save(false, ['estado']);

                Yii::$app->session->setFlash('success', 'Intervenção registada, a viatura ficou em manutenção.');
                //avisar se ja havia pedidos aprovados com esta viatura
                if ($viatura->temPedidosFuturos()) {
                    Yii::$app->session->setFlash('warning', 'Atenção: a viatura tem pedidos aprovados para os próximos dias.');
                }

                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            //o form ja vem com a viatura escolhida e a data de hoje
            $model->viatura_id = $viatura_id;
            $model->data = date('Y-m-d');
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    //escrever o trabalho feito numa intervencao em curso
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        //depois de concluida ja nao se mexe
        if ($model->estado != manutencao::ESTADO_EM_CURSO) {
            Yii::$app->session->setFlash('error', 'A intervenção já foi concluída.');

            return $this->redirect(['view', 'id' => $model->id]);
        }

        //so grava o trabalho feito e as horas, o resto nao muda
        if ($model->load($this->request->post()) && $model->save(true, ['trabalho_feito', 'horas_trabalho'])) {
            Yii::$app->session->setFlash('success', 'Trabalho feito guardado.');

            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    //concluir a intervencao, a viatura volta a ficar disponivel
    public function actionConcluir($id)
    {
        $model = $this->findModel($id);

        if ($model->estado != manutencao::ESTADO_EM_CURSO) {
            Yii::$app->session->setFlash('error', 'A intervenção já foi concluída.');

            return $this->redirect(['view', 'id' => $model->id]);
        }

        //sem o trabalho feito escrito nao se pode concluir
        if (!$model->trabalho_feito) {
            Yii::$app->session->setFlash('error', 'Escreva primeiro o trabalho feito.');

            return $this->redirect(['update', 'id' => $model->id]);
        }

        $model->estado = manutencao::ESTADO_CONCLUIDA;
        $model->save(false, ['estado']);

        //ver se a viatura ainda tem outra intervencao por concluir
        $porConcluir = manutencao::find()
            ->where(['viatura_id' => $model->viatura_id, 'estado' => manutencao::ESTADO_EM_CURSO])
            ->count();

        //so volta a disponivel se nao houver mais nenhuma e se ainda estiver em manutencao
        $viatura = $model->viatura;
        if ($porConcluir == 0 && $viatura->estado == viatura::ESTADO_MANUTENCAO) {
            $viatura->estado = viatura::ESTADO_DISPONIVEL;
            $viatura->save(false, ['estado']);
        }

        Yii::$app->session->setFlash('success', 'Intervenção concluída.');

        return $this->redirect(['view', 'id' => $model->id]);
    }

    //procura a intervencao pelo id, se nao existir da erro 404
    protected function findModel($id)
    {
        if (($model = manutencao::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    //o mesmo para a viatura
    protected function findViatura($id)
    {
        if (($viatura = viatura::findOne(['id' => $id])) !== null) {
            return $viatura;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
