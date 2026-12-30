<?php

namespace backend\modules\api\controllers;

use backend\modules\api\components\ApiController;
use common\models\viatura;
use yii\data\ActiveDataProvider;
use yii\web\BadRequestHttpException;

//controlador da API para as viaturas (catalogo da app)
//rotas criadas pela UrlRule no main.php (todas com ?access-token=TOKEN):
//  GET    /api/viaturas                      -> lista as viaturas que nao foram removidas (index)
//  GET    /api/viaturas/1                    -> mostra a viatura com id 1 (view)
//  POST   /api/viaturas                      -> cria uma viatura (create, so coordenador)
//  PUT    /api/viaturas/1                    -> altera a viatura 1 (update, so coordenador)
//  DELETE /api/viaturas/1                    -> remove a viatura 1 (soft delete, so coordenador)
//  GET    /api/viaturas/1/disponibilidade?inicio=AAAA-MM-DD&fim=AAAA-MM-DD -> se esta livre nessas datas
class ViaturaController extends ApiController
{
    //modelo que esta API usa (tabela viatura da base de dados)
    public $modelClass = 'common\models\viatura';

    //mudar as actions que o ActiveController ja traz
    public function actions()
    {
        $actions = parent::actions();

        //a lista nao mostra as viaturas removidas
        $actions['index']['prepareDataProvider'] = [$this, 'listaViaturas'];

        //o delete e feito por nos (soft delete), como no backoffice
        unset($actions['delete']);

        return $actions;
    }

    //dados da lista (index): todas menos as removidas
    public function listaViaturas()
    {
        return new ActiveDataProvider([
            'query' => viatura::find()->where(['<>', 'estado', viatura::ESTADO_APAGADA]),
        ]);
    }

    //autorizacao: o Yii chama isto antes de cada action do CRUD (Ficha 5)
    public function checkAccess($action, $model = null, $params = [])
    {
        //ver o catalogo: colaborador (verCatalogo) ou coordenador (verViatura)
        if ($action === 'index' || $action === 'view') {
            if (!\Yii::$app->user->can('verCatalogo')) {
                $this->exigir('verViatura');
            }
        }
        //criar, alterar e remover viaturas e so para o coordenador, igual ao backoffice
        if ($action === 'create') {
            $this->exigir('criarViatura');
        }
        if ($action === 'update') {
            $this->exigir('editarViatura');
        }
        if ($action === 'delete') {
            $this->exigir('eliminarViatura');
        }
    }

    //DELETE /api/viaturas/1 -> soft delete: a viatura nao e apagada, so muda o estado (nao se perdem as atribuicoes)
    public function actionDelete($id)
    {
        $model = $this->encontrar($id);
        $this->checkAccess('delete', $model);

        $model->estado = viatura::ESTADO_APAGADA;
        $model->save(false, ['estado']);

        //204 = correu bem e nao ha nada para devolver
        \Yii::$app->response->statusCode = 204;
    }

    //GET /api/viaturas/1/disponibilidade?inicio=2027-01-10&fim=2027-01-12 (acao personalizada, Ficha 4)
    //serve para o calendario da app nao deixar escolher datas ocupadas
    public function actionDisponibilidade($id, $inicio, $fim)
    {
        $model = $this->encontrar($id);
        $this->checkAccess('view', $model);

        //as datas tem de vir no formato AAAA-MM-DD
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $inicio) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $fim)) {
            throw new BadRequestHttpException('As datas têm de estar no formato AAAA-MM-DD.');
        }
        if ($fim < $inicio) {
            throw new BadRequestHttpException('A data de fim tem de ser depois da data de início.');
        }

        return [
            'viatura_id' => $model->id,
            'inicio' => $inicio,
            'fim' => $fim,
            //usa o metodo que ja existe no modelo viatura
            'livre' => $model->estaLivre($inicio, $fim),
        ];
    }
}
