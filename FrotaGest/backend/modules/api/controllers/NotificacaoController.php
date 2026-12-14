<?php

namespace backend\modules\api\controllers;

use backend\modules\api\components\ApiController;
use common\models\notificacao;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\ForbiddenHttpException;

//controlador da API para as notificacoes do user (RF-AM-24)
//rotas no main.php (todas com ?access-token=TOKEN):
//  GET    /api/notificacoes          -> lista as notificacoes do user, as mais recentes primeiro (index)
//  GET    /api/notificacoes/1        -> mostra a notificacao 1 (view)
//  POST   /api/notificacoes          -> envia uma notificacao a um user (create, so coordenador)
//  PUT    /api/notificacoes/1        -> marcar como lida: {"lida":1} (update)
//  DELETE /api/notificacoes/1        -> apaga a notificacao 1 (delete)
//acoes personalizadas (Ficha 4):
//  GET    /api/notificacoes/porler   -> quantas estao por ler (para o sino da app)
//  PUT    /api/notificacoes/lidas    -> marca todas como lidas
class NotificacaoController extends ApiController
{
    //modelo que esta API usa (tabela notificacao)
    public $modelClass = 'common\models\notificacao';

    //mudar as actions que o ActiveController ja traz
    public function actions()
    {
        $actions = parent::actions();

        //a lista so tem as notificacoes do user
        $actions['index']['prepareDataProvider'] = [$this, 'listaNotificacoes'];

        //o create e o update tem regras proprias, sao feitos por nos (em baixo)
        unset($actions['create'], $actions['update']);

        return $actions;
    }

    //dados da lista (index): so as do user do token
    public function listaNotificacoes()
    {
        $query = notificacao::find()
            ->where(['utilizador_id' => Yii::$app->user->id])
            ->orderBy(['data_envio' => SORT_DESC, 'id' => SORT_DESC]);

        //filtro opcional: /api/notificacoes?lida=0 so as por ler
        $lida = Yii::$app->request->get('lida');
        if ($lida !== null) {
            $query->andWhere(['lida' => $lida]);
        }

        return new ActiveDataProvider(['query' => $query]);
    }

    //autorizacao: o Yii chama isto antes de cada action do CRUD (Ficha 5)
    public function checkAccess($action, $model = null, $params = [])
    {
        $this->exigir('verNotificacoes');

        //cada user so ve e mexe nas suas notificacoes
        if ($model !== null && $model->utilizador_id != Yii::$app->user->id) {
            throw new ForbiddenHttpException('Esta notificação não é sua.');
        }
    }

    //POST /api/notificacoes -> {"utilizador_id":4,"tipo":"pedido","titulo":"...","mensagem":"..."}
    public function actionCreate()
    {
        //quem gere os pedidos (coordenador) e que envia avisos aos colaboradores
        $this->exigir('verRequisicao');

        $dados = Yii::$app->request->getBodyParams();

        $model = new notificacao();
        $model->utilizador_id = $dados['utilizador_id'] ?? null;
        $model->requisicao_id = $dados['requisicao_id'] ?? null;
        $model->tipo = $dados['tipo'] ?? notificacao::TIPO_PEDIDO;
        $model->titulo = $dados['titulo'] ?? null;
        $model->mensagem = $dados['mensagem'] ?? null;
        //comeca por ler, com a data de agora (igual ao notificacao::criar)
        $model->lida = 0;
        $model->data_envio = date('Y-m-d H:i:s');

        if ($model->save()) {
            //201 = criado
            Yii::$app->response->statusCode = 201;
        }

        //se houver erros o Yii devolve 422 com a lista dos erros
        return $model;
    }

    //PUT /api/notificacoes/1 -> so se pode mudar o 'lida' (0 = por ler, 1 = lida)
    public function actionUpdate($id)
    {
        $model = $this->encontrar($id);
        $this->checkAccess('update', $model);

        $dados = Yii::$app->request->getBodyParams();
        if (array_key_exists('lida', $dados)) {
            $model->lida = $dados['lida'] ? 1 : 0;
        }
        $model->save();

        return $model;
    }

    //GET /api/notificacoes/porler -> {"por_ler":3}
    public function actionPorler()
    {
        $this->checkAccess('porler');

        //usa o metodo que ja existe no modelo notificacao
        return ['por_ler' => (int)notificacao::contarPorLer(Yii::$app->user->id)];
    }

    //PUT /api/notificacoes/lidas -> marca todas as do user como lidas, devolve quantas mudaram
    public function actionLidas()
    {
        $this->checkAccess('lidas');

        $total = notificacao::updateAll(['lida' => 1], ['utilizador_id' => Yii::$app->user->id, 'lida' => 0]);

        return ['marcadas' => $total];
    }
}
