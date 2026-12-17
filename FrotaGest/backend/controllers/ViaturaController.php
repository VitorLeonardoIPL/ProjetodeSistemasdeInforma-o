<?php

namespace backend\controllers;

use common\models\anexo;
use common\models\viatura;
use backend\models\ViaturaSearch;
use Yii;
use yii\web\ForbiddenHttpException;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;

/**
 * ViaturaController implements the CRUD actions for viatura model.
 */
class ViaturaController extends Controller
{
    /**
     * @inheritDoc
     */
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
                            'roles' => ['verViatura'],
                        ],
                        [
                            'allow' => true,
                            'actions' => ['create'],
                            'roles' => ['criarViatura'],
                        ],
                        [
                            'allow' => true,
                            'actions' => ['update'],
                            'roles' => ['editarViatura'],
                        ],
                        [
                            'allow' => true,
                            'actions' => ['delete'],
                            'roles' => ['eliminarViatura'],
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

    /**
     * Lists all viatura models.
     *
     * @return string
     */
    public function actionIndex()
    {
        //o searchModel trata dos filtros e devolve os dados para a tabela
        $searchModel = new ViaturaSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single viatura model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);

        //documentos legais desta viatura, os que acabam mais cedo primeiro
        $documentos = new \yii\data\ActiveDataProvider([
            'query' => anexo::find()
                ->where(['viatura_id' => $model->id, 'categoria' => anexo::CATEGORIA_DOCUMENTO])
                ->orderBy('data_validade'),
        ]);

        //mostra o detalhe do registo com este id
        return $this->render('view', [
            'model' => $model,
            'documentos' => $documentos,
        ]);
    }

    /**
     * Creates a new viatura model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new viatura();

        //se veio do form carrega os dados e grava
        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                //ir buscar a imagem que veio do form
                $model->imageFile = UploadedFile::getInstance($model, 'imageFile');

                //validar primeiro e so depois guardar a imagem
                if ($model->validate()) {
                    $model->guardarFoto();
                    $model->save(false);

                    return $this->redirect(['view', 'id' => $model->id]);
                }
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing viatura model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $estadoAnterior = $model->estado;

        if ($this->request->isPost && $model->load($this->request->post())) {
            //por ou tirar o estado Removida e igual a eliminar, por isso pede essa permissao
            $mexeNoRemovida = $model->estado != $estadoAnterior
                && in_array(viatura::ESTADO_APAGADA, [$model->estado, $estadoAnterior]);
            if ($mexeNoRemovida && !Yii::$app->user->can('eliminarViatura')) {
                throw new ForbiddenHttpException('Nao tem permissao para eliminar ou repor viaturas.');
            }
            //com pedidos futuros nao se remove, fica indisponivel
            if ($model->estado == viatura::ESTADO_APAGADA && $estadoAnterior != viatura::ESTADO_APAGADA && $model->temPedidosFuturos()) {
                $model->estado = viatura::ESTADO_INDISPONIVEL;
                Yii::$app->session->setFlash('warning', 'A viatura tem pedidos futuros, ficou indisponível em vez de removida.');
            }

            //ir buscar a imagem que veio do form
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');

            if ($model->validate()) {
                $model->guardarFoto();
                $model->save(false);

                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    //soft delete - a viatura nao e apagada, so muda o estado
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        //com pedidos futuros nao se remove, fica indisponivel
        if ($model->temPedidosFuturos()) {
            $model->estado = viatura::ESTADO_INDISPONIVEL;
            Yii::$app->session->setFlash('warning', 'A viatura tem pedidos futuros, ficou indisponível em vez de removida.');
        } else {
            $model->estado = viatura::ESTADO_APAGADA;
        }

        $model->save(false, ['estado']);

        return $this->redirect(['index']);
    }

    /**
     * Finds the viatura model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return viatura the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        //procura pelo id, se nao existir da erro 404
        if (($model = viatura::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
