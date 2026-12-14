<?php

namespace backend\modules\api\controllers;

use backend\modules\api\components\ApiController;
use common\models\fatura_combustivel;
use common\models\requisicao;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\ConflictHttpException;

//controlador da API para as faturas de combustivel (RF-AM-13 e RF-AM-16)
//rotas no main.php (todas com ?access-token=TOKEN):
//  GET    /api/faturas        -> lista as faturas das requisicoes do user (index)
//  GET    /api/faturas/1      -> mostra a fatura 1 (view)
//  POST   /api/faturas        -> regista uma fatura numa requisicao aprovada ou em curso (create)
//  PUT    /api/faturas/1      -> corrige os valores lidos da foto (update)
//  DELETE /api/faturas/1      -> apaga uma fatura registada por engano (delete)
class FaturaController extends ApiController
{
    //modelo que esta API usa (tabela fatura_combustivel)
    public $modelClass = 'common\models\fatura_combustivel';

    //campos que a app pode enviar (a data e a atribuicao sao decididas pelo servidor)
    private const CAMPOS_APP = ['fotografia', 'litros', 'valor'];

    //mudar as actions que o ActiveController ja traz
    public function actions()
    {
        $actions = parent::actions();

        //a lista so tem as faturas que o user pode ver
        $actions['index']['prepareDataProvider'] = [$this, 'listaFaturas'];

        //o create e o update tem regras proprias, sao feitos por nos (em baixo)
        unset($actions['create'], $actions['update']);

        return $actions;
    }

    //dados da lista (index): o coordenador ve todas, o colaborador so as das suas requisicoes
    public function listaFaturas()
    {
        $query = fatura_combustivel::find()->orderBy(['fatura_combustivel.data_registo' => SORT_DESC]);

        if (!Yii::$app->user->can('verFaturas')) {
            //fatura -> atribuicao -> requisicao -> utilizador
            $query->joinWith('atribuicao.requisicao')
                ->where(['requisicao.utilizador_id' => Yii::$app->user->id]);
        }

        return new ActiveDataProvider(['query' => $query]);
    }

    //autorizacao: o Yii chama isto antes do index, view e delete (Ficha 5)
    public function checkAccess($action, $model = null, $params = [])
    {
        if ($model === null) {
            return;
        }

        //o coordenador pode ver todas as faturas
        if ($action === 'view' && Yii::$app->user->can('verFaturas')) {
            return;
        }

        //anexarFatura usa a regra do dono: so mexe nas faturas das suas requisicoes
        $this->exigir('anexarFatura', ['requisicao' => $model->atribuicao->requisicao]);
    }

    //POST /api/faturas -> a app envia {"requisicao_id":1,"fotografia":"...","litros":40,"valor":70.5}
    public function actionCreate()
    {
        $dados = Yii::$app->request->getBodyParams();

        //a app conhece a requisicao; a fatura fica ligada a atribuicao dessa requisicao
        $requisicao = requisicao::findOne($dados['requisicao_id'] ?? null);
        if ($requisicao === null) {
            throw new \yii\web\NotFoundHttpException('Requisição não encontrada.');
        }
        $this->exigir('anexarFatura', ['requisicao' => $requisicao]);

        //so ha viatura (e combustivel) depois de o pedido ser aprovado
        if (!$requisicao->atribuicao || !in_array($requisicao->estado, [requisicao::ESTADO_APROVADA, requisicao::ESTADO_EM_CURSO])) {
            throw new ConflictHttpException('Só é possível registar faturas em requisições aprovadas ou em curso.');
        }

        $model = new fatura_combustivel();
        $this->copiarCampos($model, $dados);
        $model->atribuicao_id = $requisicao->atribuicao->id;
        $model->data_registo = date('Y-m-d H:i:s');

        if ($model->save()) {
            //201 = criado
            Yii::$app->response->statusCode = 201;
        }

        //se houver erros o Yii devolve 422 com a lista dos erros
        return $model;
    }

    //PUT /api/faturas/1 -> corrigir os litros, o valor ou a foto
    public function actionUpdate($id)
    {
        $model = $this->encontrar($id);
        $this->checkAccess('update', $model);

        $this->copiarCampos($model, Yii::$app->request->getBodyParams());
        $model->save();

        return $model;
    }

    //passar para o modelo so os campos que a app pode mudar
    private function copiarCampos($model, $dados)
    {
        foreach (self::CAMPOS_APP as $campo) {
            if (array_key_exists($campo, $dados)) {
                $model->$campo = $dados[$campo];
            }
        }
    }
}
