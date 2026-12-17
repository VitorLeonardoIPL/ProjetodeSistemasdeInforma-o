<?php

namespace frontend\controllers;

use common\models\atribuicao;
use common\models\manutencao;
use common\models\requisicao;
use common\models\viatura;
use frontend\models\ViaturaSearch;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * CatalogoController mostra ao colaborador o catalogo de viaturas (RF-FO-04).
 */
class CatalogoController extends Controller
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
                //a permissao verCatalogo ja vem dada ao colaborador no rbac/init
                'access' => [
                    'class' => AccessControl::className(),
                    'rules' => [
                        [
                            'allow' => true,
                            'actions' => ['index', 'view'],
                            'roles' => ['verCatalogo'],
                        ],
                    ],
                ],
            ]
        );
    }

    /**
     * Lista as viaturas do catalogo.
     *
     * @return string
     */
    public function actionIndex()
    {
        //o searchModel trata dos filtros e devolve as viaturas para a lista
        $searchModel = new ViaturaSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Mostra uma viatura com o calendario de disponibilidade do mes (RF-FO-05).
     *
     * @param int $id ID da viatura
     * @param string|null $mes mes a mostrar no formato AAAA-MM; sem ele mostra o mes de hoje
     * @return string
     * @throws NotFoundHttpException se a viatura nao existir ou estiver apagada
     */
    public function actionView($id, $mes = null)
    {
        $viatura = $this->findModel($id);

        //o mes vem no URL; se vier vazio ou mal escrito usa o mes de hoje
        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', (string) $mes)) {
            $mes = date('Y-m');
        }

        return $this->render('view', [
            'model' => $viatura,
            'mes' => $mes,
            'dias' => $this->estadoDosDias($viatura, $mes),
        ]);
    }

    /**
     * Devolve o estado de cada dia do mes: 'livre', 'reservado' ou 'manutencao'.
     * O resultado e uma lista dia => estado, por exemplo [1 => 'livre', 2 => 'reservado', ...].
     *
     * @param viatura $viatura
     * @param string $mes AAAA-MM
     * @return array
     */
    private function estadoDosDias($viatura, $mes)
    {
        $primeiro = $mes . '-01';
        $ultimo = date('Y-m-t', strtotime($primeiro));

        //comeca com todos os dias livres
        $dias = [];
        for ($d = 1; $d <= (int) date('t', strtotime($primeiro)); $d++) {
            $dias[$d] = 'livre';
        }

        //reservados: pedidos aprovados ou em curso desta viatura que tocam neste mes
        //(a mesma regra do estaLivre() no modelo viatura)
        $atribuicoes = atribuicao::find()
            ->joinWith('requisicao')
            ->where(['atribuicao.viatura_id' => $viatura->id])
            ->andWhere(['requisicao.estado' => [requisicao::ESTADO_APROVADA, requisicao::ESTADO_EM_CURSO]])
            ->andWhere(['<=', 'requisicao.data_inicio', $ultimo])
            ->andWhere(['>=', 'requisicao.data_fim', $primeiro])
            ->all();

        foreach ($atribuicoes as $atribuicao) {
            //so conta os dias do pedido que estao dentro deste mes (datas AAAA-MM-DD comparam-se como texto)
            $inicio = max($atribuicao->requisicao->data_inicio, $primeiro);
            $fim = min($atribuicao->requisicao->data_fim, $ultimo);

            for ($dia = strtotime($inicio); $dia <= strtotime($fim); $dia = strtotime('+1 day', $dia)) {
                $dias[(int) date('j', $dia)] = 'reservado';
            }
        }

        //manutencao: o dia de cada intervencao em curso desta viatura (a tabela so tem uma data)
        $manutencoes = manutencao::find()
            ->where(['viatura_id' => $viatura->id, 'estado' => manutencao::ESTADO_EM_CURSO])
            ->andWhere(['between', 'data', $primeiro, $ultimo])
            ->all();

        foreach ($manutencoes as $manutencao) {
            $dias[(int) date('j', strtotime($manutencao->data))] = 'manutencao';
        }

        return $dias;
    }

    /**
     * Procura a viatura pelo id; as apagadas nao existem para o catalogo.
     *
     * @param int $id ID
     * @return viatura
     * @throws NotFoundHttpException
     */
    protected function findModel($id)
    {
        $viatura = viatura::find()
            ->with('categoria')
            ->where(['id' => $id])
            ->andWhere(['<>', 'estado', viatura::ESTADO_APAGADA])
            ->one();

        if ($viatura === null) {
            throw new NotFoundHttpException('A viatura não existe.');
        }

        return $viatura;
    }
}
