<?php

namespace backend\modules\api\controllers;

use backend\modules\api\components\ApiController;
use common\models\checklist;
use common\models\fatura_combustivel;
use common\models\log_auditoria;
use common\models\requisicao;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\BadRequestHttpException;
use yii\web\ConflictHttpException;

//controlador da API para as requisicoes (pedidos de viatura do colaborador)
//rotas no main.php (todas com ?access-token=TOKEN):
//  GET    /api/requisicoes                 -> lista as requisicoes do user (index)
//  GET    /api/requisicoes/1               -> mostra a requisicao 1 (view)
//  POST   /api/requisicoes                 -> faz um pedido novo (create)
//  PUT    /api/requisicoes/1               -> altera um pedido que ainda esta pendente (update)
//  DELETE /api/requisicoes/1               -> cancela um pedido pendente (fica 'cancelada', nao se apaga)
//master/detail (acoes personalizadas, Ficha 4):
//  GET    /api/requisicoes/1/detalhe       -> requisicao + viatura atribuida + km + combustivel
//  GET    /api/requisicoes/1/faturas       -> faturas de combustivel desta requisicao
//  GET    /api/requisicoes/1/checklists    -> checklists de rececao e entrega desta requisicao
//  POST   /api/requisicoes/1/checklists    -> grava a rececao ou a entrega (muda o estado do pedido)
class RequisicaoController extends ApiController
{
    //modelo que esta API usa (tabela requisicao)
    public $modelClass = 'common\models\requisicao';

    //campos que a app pode enviar no POST e no PUT (o resto e decidido pelo servidor)
    private const CAMPOS_APP = ['categoria_id', 'data_inicio', 'data_fim', 'destino', 'link_trajeto', 'motivo'];

    //mudar as actions que o ActiveController ja traz
    public function actions()
    {
        $actions = parent::actions();

        //a lista so tem as requisicoes que o user pode ver
        $actions['index']['prepareDataProvider'] = [$this, 'listaRequisicoes'];

        //o create, update e delete tem regras proprias, sao feitos por nos (em baixo)
        unset($actions['create'], $actions['update'], $actions['delete']);

        return $actions;
    }

    //dados da lista (index): o coordenador ve todas, o colaborador so as dele
    public function listaRequisicoes()
    {
        $query = requisicao::find()->orderBy(['data_pedido' => SORT_DESC]);

        if (!Yii::$app->user->can('verRequisicao')) {
            $query->where(['utilizador_id' => Yii::$app->user->id]);
        }

        //filtro opcional: /api/requisicoes?estado=pendente
        $estado = Yii::$app->request->get('estado');
        if ($estado !== null) {
            $query->andWhere(['estado' => $estado]);
        }

        return new ActiveDataProvider(['query' => $query]);
    }

    //autorizacao: o Yii chama isto antes do index e do view (Ficha 5)
    public function checkAccess($action, $model = null, $params = [])
    {
        //ver uma requisicao: o coordenador ve todas, o colaborador so as dele (regra do dono do RBAC)
        if ($action === 'view' && $model !== null && !Yii::$app->user->can('verRequisicao')) {
            $this->exigir('verPropriaRequisicao', ['requisicao' => $model]);
        }
    }

    //POST /api/requisicoes -> pedido novo, fica pendente ate o coordenador aprovar no backoffice
    public function actionCreate()
    {
        $this->exigir('criarRequisicao');

        $model = new requisicao();
        $this->copiarCampos($model);

        //estes campos nao vem da app: o pedido e sempre do user do token e comeca pendente
        $model->utilizador_id = Yii::$app->user->id;
        $model->estado = requisicao::ESTADO_PENDENTE;
        $model->data_pedido = date('Y-m-d H:i:s');

        if ($this->validar($model)) {
            $model->save(false);
            //fica no log o pedido feito pela app
            log_auditoria::registar('Criou o pedido', 'requisicao', $model->id, 'Destino ' . $model->destino);
            //201 = criado
            Yii::$app->response->statusCode = 201;
        }

        //se houver erros o Yii devolve 422 com a lista dos erros
        return $model;
    }

    //PUT /api/requisicoes/1 -> o colaborador altera o pedido dele enquanto esta pendente
    public function actionUpdate($id)
    {
        $model = $this->encontrar($id);
        $this->exigir('verPropriaRequisicao', ['requisicao' => $model]);
        $this->exigirPendente($model);

        $this->copiarCampos($model);

        if ($this->validar($model)) {
            $model->save(false);
        }

        return $model;
    }

    //DELETE /api/requisicoes/1 -> cancelar o pedido (RF-AM-08); nao se apaga para ficar no historico
    public function actionDelete($id)
    {
        $model = $this->encontrar($id);
        //cancelarRequisicao usa a regra do dono: so cancela os seus pedidos
        $this->exigir('cancelarRequisicao', ['requisicao' => $model]);
        $this->exigirPendente($model);

        $model->estado = requisicao::ESTADO_CANCELADA;
        $model->save(false, ['estado']);
        //fica no log o cancelamento feito pela app
        log_auditoria::registar('Cancelou o pedido', 'requisicao', $model->id);

        //204 = correu bem e nao ha nada para devolver
        Yii::$app->response->statusCode = 204;
    }

    //GET /api/requisicoes/1/detalhe -> tudo o que o ecra de detalhe da app precisa (RF-AM-07)
    public function actionDetalhe($id)
    {
        $model = $this->encontrar($id);
        $this->checkAccess('view', $model);

        $atribuicao = $model->atribuicao;

        return [
            'requisicao' => $model,
            'categoria' => $model->categoria ? $model->categoria->nome : null,
            'duracao_dias' => $model->duracao,
            //so existe depois de o coordenador aprovar e escolher a viatura
            'viatura' => $atribuicao ? $atribuicao->viatura : null,
            'km_percorridos' => $model->kmPercorridos,
            'litros' => (float)$model->litros,
            'valor_combustivel' => (float)$model->valorCombustivel,
        ];
    }

    //GET /api/requisicoes/1/faturas -> master (requisicao) / detail (faturas de combustivel)
    public function actionFaturas($id)
    {
        $model = $this->encontrar($id);
        $this->checkAccess('view', $model);

        //sem atribuicao (pedido ainda nao aprovado) nao ha faturas
        if (!$model->atribuicao) {
            return [];
        }

        return fatura_combustivel::find()
            ->where(['atribuicao_id' => $model->atribuicao->id])
            ->orderBy(['data_registo' => SORT_ASC])
            ->all();
    }

    //GET /api/requisicoes/1/checklists -> master (requisicao) / detail (checklists de rececao e entrega)
    public function actionChecklists($id)
    {
        $model = $this->encontrar($id);
        $this->checkAccess('view', $model);

        if (!$model->atribuicao) {
            return [];
        }

        return checklist::find()
            ->where(['atribuicao_id' => $model->atribuicao->id])
            ->orderBy(['data_hora' => SORT_ASC])
            ->all();
    }

    //POST /api/requisicoes/1/checklists -> a app grava a rececao ou a entrega da viatura
    //corpo JSON: {"tipo":"rececao","km":1500,"estado_geral":"Bom","docs_a_bordo":1,"observacoes":""}
    //rececao: o pedido passa de aprovada a em curso. entrega: passa de em curso a concluida
    public function actionGravarChecklist($id)
    {
        $model = $this->encontrar($id);
        //so o dono do pedido (regra do dono do RBAC)
        $this->exigir('registarChecklist', ['requisicao' => $model]);

        if (!$model->atribuicao) {
            throw new ConflictHttpException('Este pedido ainda não tem viatura.');
        }

        $dados = Yii::$app->request->getBodyParams();
        $tipo = $dados['tipo'] ?? '';
        if ($tipo !== checklist::TIPO_RECECAO && $tipo !== checklist::TIPO_ENTREGA) {
            throw new BadRequestHttpException('O tipo tem de ser rececao ou entrega.');
        }

        //se ja existir e so uma correcao, o estado do pedido nao muda
        $checklist = $model->checklistDoTipo($tipo);
        $nova = $checklist === null;

        if ($nova) {
            $estadoNecessario = $tipo === checklist::TIPO_RECECAO ? requisicao::ESTADO_APROVADA : requisicao::ESTADO_EM_CURSO;
            if ($model->estado !== $estadoNecessario) {
                throw new ConflictHttpException($tipo === checklist::TIPO_RECECAO
                    ? 'Só se faz a receção de um pedido aprovado.'
                    : 'Primeiro tem de fazer a receção.');
            }
            $checklist = new checklist();
            $checklist->atribuicao_id = $model->atribuicao->id;
            $checklist->tipo = $tipo;
            $checklist->data_hora = date('Y-m-d H:i:s');
        }

        foreach (['km', 'estado_geral', 'docs_a_bordo', 'observacoes'] as $campo) {
            if (array_key_exists($campo, $dados)) {
                $checklist->$campo = $dados[$campo];
            }
        }

        $checklist->validate();

        //os km da entrega nao podem ser menos do que os da rececao
        $outra = $model->checklistDoTipo($tipo === checklist::TIPO_RECECAO ? checklist::TIPO_ENTREGA : checklist::TIPO_RECECAO);
        if ($outra && !$checklist->hasErrors('km')) {
            $errado = $tipo === checklist::TIPO_ENTREGA ? $checklist->km < $outra->km : $checklist->km > $outra->km;
            if ($errado) {
                $checklist->addError('km', 'Os km da entrega não podem ser menos do que os da receção.');
            }
        }

        if ($checklist->hasErrors()) {
            //o Yii devolve 422 com a lista dos erros
            return $checklist;
        }

        $checklist->save(false);

        if ($nova) {
            $model->estado = $tipo === checklist::TIPO_RECECAO ? requisicao::ESTADO_EM_CURSO : requisicao::ESTADO_CONCLUIDA;
            $model->save(false, ['estado']);
            log_auditoria::registar($tipo === checklist::TIPO_RECECAO ? 'Fez a receção' : 'Fez a entrega', 'requisicao', $model->id);
            Yii::$app->response->statusCode = 201;
        }

        //a viatura fica com os km mais recentes
        $viatura = $model->atribuicao->viatura;
        if ($checklist->km > $viatura->km_atual) {
            $viatura->km_atual = $checklist->km;
            $viatura->save(false, ['km_atual']);
        }

        return $checklist;
    }

    //passar para o modelo so os campos que a app pode mudar (vem no corpo JSON do pedido)
    private function copiarCampos($model)
    {
        $dados = Yii::$app->request->getBodyParams();

        foreach (self::CAMPOS_APP as $campo) {
            if (array_key_exists($campo, $dados)) {
                $model->$campo = $dados[$campo];
            }
        }
    }

    //regras do modelo + a data de fim nao pode ser antes da data de inicio
    private function validar($model)
    {
        $model->validate();

        if (!$model->hasErrors('data_inicio') && !$model->hasErrors('data_fim') && $model->data_fim < $model->data_inicio) {
            $model->addError('data_fim', 'A data de fim tem de ser depois da data de início.');
        }

        return !$model->hasErrors();
    }

    //so se mexe em pedidos pendentes (depois de aprovado ou recusado ja nao)
    private function exigirPendente($model)
    {
        if ($model->estado !== requisicao::ESTADO_PENDENTE) {
            //409 = conflito com o estado atual do registo
            throw new ConflictHttpException('Só é possível alterar ou cancelar pedidos pendentes.');
        }
    }
}
