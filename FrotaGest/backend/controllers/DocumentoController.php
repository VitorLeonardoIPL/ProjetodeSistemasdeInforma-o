<?php

namespace backend\controllers;

use common\models\anexo;
use common\models\log_auditoria;
use common\models\viatura;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;

/**
 * Documentos legais das viaturas (seguro, inspecao e IUC), usa a tabela anexo
 */
class DocumentoController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                //so entra quem tem a permissao gerirDocumentos
                'access' => [
                    'class' => AccessControl::className(),
                    'rules' => [
                        [
                            'allow' => true,
                            'actions' => ['create', 'delete'],
                            'roles' => ['gerirDocumentos'],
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

    //registar um documento novo numa viatura
    public function actionCreate($viatura)
    {
        //se a viatura nao existir da erro 404
        $viaturaModel = viatura::findOne($viatura);
        if ($viaturaModel === null) {
            throw new NotFoundHttpException('A viatura não existe.');
        }

        $model = new anexo();

        if ($this->request->isPost && $model->load($this->request->post())) {
            //estes campos nao vem do form
            $model->viatura_id = $viaturaModel->id;
            $model->categoria = anexo::CATEGORIA_DOCUMENTO;
            $model->data_registo = date('Y-m-d H:i:s');
            //ir buscar o ficheiro que veio do form
            $model->ficheiroUpload = UploadedFile::getInstance($model, 'ficheiroUpload');

            //validar primeiro o que veio do form e so depois guardar o ficheiro
            if ($model->validate(['tipo', 'data_validade', 'ficheiroUpload'])) {
                $model->guardarFicheiro();
                //ja esta tudo validado, grava
                $model->save(false);
                log_auditoria::registar('Registou o documento', 'anexo', $model->id, anexo::tipoLabels()[$model->tipo] . ' de ' . $viaturaModel->matricula);
                Yii::$app->session->setFlash('success', 'Documento registado.');

                return $this->redirect(['viatura/view', 'id' => $viaturaModel->id]);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'viatura' => $viaturaModel,
        ]);
    }

    //remover um documento (apaga tambem o ficheiro)
    public function actionDelete($id)
    {
        $model = anexo::findOne(['id' => $id, 'categoria' => anexo::CATEGORIA_DOCUMENTO]);
        if ($model === null) {
            throw new NotFoundHttpException('O documento não existe.');
        }

        $viaturaId = $model->viatura_id;
        $ficheiro = Yii::getAlias('@webroot/' . $model->ficheiro);
        $model->delete();
        if (is_file($ficheiro)) {
            unlink($ficheiro);
        }
        log_auditoria::registar('Removeu o documento', 'anexo', $id);

        return $this->redirect(['viatura/view', 'id' => $viaturaId]);
    }
}
