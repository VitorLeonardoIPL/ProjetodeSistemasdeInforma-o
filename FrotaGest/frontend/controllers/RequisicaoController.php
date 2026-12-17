<?php

namespace frontend\controllers;

use common\models\categoria;
use common\models\notificacao;
use common\models\requisicao;
use common\models\User;
use frontend\models\PedidoForm;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;

/**
 * RequisicaoController deixa o colaborador pedir uma viatura em quatro passos (RF-FO-06).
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
                //aqui ve se o user tem permissao no RBAC antes de entrar em cada action
                //sem login manda para a pagina de login
                'access' => [
                    'class' => AccessControl::className(),
                    'rules' => [
                        [
                            'allow' => true,
                            'actions' => ['create'],
                            'roles' => ['criarRequisicao'],
                        ],
                    ],
                ],
            ]
        );
    }

    /**
     * Mostra o passo pedido do pedido de viatura.
     * Passo 1 datas, 2 categoria, 3 destino/motivo/link do Maps, 4 confirmacao.
     * Os dados de cada passo ficam na sessao ate ao passo 4, que e o unico que grava.
     *
     * @param int $passo numero do passo (1 a 4)
     * @return string|\yii\web\Response
     */
    public function actionCreate($passo = 1)
    {
        $passo = (int) $passo;
        if ($passo < 1 || $passo > 4) {
            $passo = 1;
        }

        $sessao = Yii::$app->session;
        //os dados ja preenchidos nos passos anteriores: campo => valor
        $dados = $sessao->get('pedido', []);

        //vindo do calendario de uma viatura: ?inicio=AAAA-MM-DD&categoria=id traz a categoria pre-escolhida
        //(a data so e mostrada no passo 1 mais abaixo; nada e gravado antes de o utilizador carregar em Seguinte)
        $categoriaId = (int) Yii::$app->request->get('categoria');
        if ($passo == 1 && Yii::$app->request->isGet && $categoriaId && categoria::findOne($categoriaId)) {
            $dados['categoria_id'] = $categoriaId;
            $sessao->set('pedido', $dados);
        }

        //nao deixa saltar passos: se falta preencher um anterior, volta a esse
        $emFalta = $this->primeiroPassoEmFalta($dados);
        if ($passo > $emFalta) {
            return $this->redirect(['create', 'passo' => $emFalta]);
        }

        //passo 4: confirmar e gravar
        if ($passo == 4) {
            return $this->confirmar($dados);
        }

        //passos 1 a 3: um formulario por passo, que so valida os campos desse passo
        $model = new PedidoForm();
        $model->scenario = "passo$passo";
        //mostra o que ja foi escrito, por exemplo ao voltar atras
        $model->setAttributes($dados);

        //o dia clicado no calendario aparece como inicio e fim; o utilizador ajusta a data final se precisar
        $inicio = Yii::$app->request->get('inicio');
        if ($passo == 1 && Yii::$app->request->isGet && preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $inicio)) {
            $model->data_inicio = $inicio;
            $model->data_fim = $inicio;
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            //guarda na sessao so os campos deste passo e passa ao seguinte
            $sessao->set('pedido', array_merge($dados, $model->getAttributes($model->activeAttributes())));

            return $this->redirect(['create', 'passo' => $passo + 1]);
        }

        return $this->render("passo$passo", [
            'model' => $model,
        ]);
    }

    /**
     * Passo 4: mostra o resumo e, no POST, grava o pedido como pendente.
     *
     * @param array $dados o que ficou na sessao nos passos 1 a 3
     * @return string|\yii\web\Response
     */
    private function confirmar($dados)
    {
        //so grava por POST (o botao Confirmar); por GET mostra so o resumo
        if (Yii::$app->request->isPost) {
            $pedido = new requisicao();
            //estes campos nunca vem do formulario: preenche o controlador
            $pedido->utilizador_id = Yii::$app->user->id;
            $pedido->estado = requisicao::ESTADO_PENDENTE;
            $pedido->data_pedido = date('Y-m-d H:i:s');
            //os restantes vieram dos passos 1 a 3, ja validados
            $pedido->categoria_id = $dados['categoria_id'];
            $pedido->data_inicio = $dados['data_inicio'];
            $pedido->data_fim = $dados['data_fim'];
            $pedido->motivo = $dados['motivo'];
            $pedido->destino = $dados['destino'] ?? null;
            $pedido->link_trajeto = $dados['link_trajeto'] ?? null;

            if ($pedido->save()) {
                $this->avisarCoordenadores($pedido);
                Yii::$app->session->remove('pedido');
                Yii::$app->session->setFlash('success', 'Pedido enviado. Fica pendente até o coordenador o aprovar.');

                return $this->goHome();
            }

            Yii::$app->session->setFlash('error', 'Não foi possível guardar o pedido. Tente outra vez.');
        }

        return $this->render('passo4', [
            'dados' => $dados,
            //o nome da categoria para o resumo (so existe o id na sessao)
            'categoria' => categoria::findOne($dados['categoria_id']),
        ]);
    }

    /**
     * Cria uma notificacao para cada coordenador de frota.
     *
     * @param requisicao $pedido o pedido acabado de gravar
     */
    private function avisarCoordenadores($pedido)
    {
        $coordenadores = Yii::$app->authManager->getUserIdsByRole(User::ROLE_COORDENADOR);

        foreach ($coordenadores as $coordenadorId) {
            notificacao::criar(
                $coordenadorId,
                notificacao::TIPO_PEDIDO,
                'Novo pedido de viatura',
                Yii::$app->user->identity->username . ' pediu uma viatura de ' . $pedido->data_inicio . ' a ' . $pedido->data_fim . '.',
                $pedido->id
            );
        }
    }

    /**
     * Valida os dados da sessao passo a passo e devolve o primeiro passo (1 a 3) que ainda nao esta certo.
     * Se os tres estiverem certos devolve 4.
     *
     * @param array $dados o que ficou na sessao
     * @return int
     */
    private function primeiroPassoEmFalta($dados)
    {
        foreach ([1, 2, 3] as $numero) {
            $model = new PedidoForm();
            $model->scenario = "passo$numero";
            $model->setAttributes($dados);

            if (!$model->validate()) {
                return $numero;
            }
        }

        return 4;
    }
}
