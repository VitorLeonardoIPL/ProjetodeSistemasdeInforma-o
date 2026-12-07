<?php

use common\models\categoria;
use common\models\requisicao;
use common\models\User;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\RequisicaoSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Requisições';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="requisicao-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            //mostrar o username em vez do id
            [
                'attribute' => 'utilizador_id',
                'value' => function ($model) {
                    return $model->utilizador->username;
                },
                'filter' => ArrayHelper::map(User::find()->orderBy('username')->all(), 'id', 'username'),
            ],
            //mostrar o nome da categoria
            [
                'attribute' => 'categoria_id',
                'value' => function ($model) {
                    return $model->categoria->nome;
                },
                'filter' => ArrayHelper::map(categoria::find()->orderBy('nome')->all(), 'id', 'nome'),
            ],
            'data_inicio',
            'data_fim',
            [
                'attribute' => 'estado',
                'value' => function ($model) {
                    return requisicao::estadoLabels()[$model->estado] ?? $model->estado;
                },
                'filter' => requisicao::estadoLabels(),
            ],
            //so interessa saber as viaturas livres nos pedidos pendentes
            [
                'label' => 'Viaturas livres',
                'value' => function ($model) {
                    return $model->estado == requisicao::ESTADO_PENDENTE ? $model->viaturasLivres : '-';
                },
            ],
            //'destino',
            //'motivo',
            //'motivo_recusa',
            //'data_pedido',
            [
                'class' => ActionColumn::className(),
                //no backoffice nao se cria nem edita requisicoes, so se ve, aprova ou recusa
                'template' => '{view} {aprovar} {recusar}',
                'buttons' => [
                    //sem viaturas livres o botao fica desativado
                    'aprovar' => function ($url, $model) {
                        if ($model->viaturasLivres == 0) {
                            return Html::button('Aprovar', ['class' => 'btn btn-sm btn-secondary', 'disabled' => true, 'title' => 'Sem viaturas livres']);
                        }

                        return Html::a('Aprovar', $url, ['class' => 'btn btn-sm btn-success']);
                    },
                    'recusar' => function ($url) {
                        return Html::a('Recusar', $url, ['class' => 'btn btn-sm btn-danger']);
                    },
                ],
                //so nos pendentes e a quem tem a permissao
                'visibleButtons' => [
                    'aprovar' => function ($model) {
                        return $model->estado == requisicao::ESTADO_PENDENTE && Yii::$app->user->can('aprovarRequisicao') && Yii::$app->user->can('atribuirViatura');
                    },
                    'recusar' => function ($model) {
                        return $model->estado == requisicao::ESTADO_PENDENTE && Yii::$app->user->can('recusarRequisicao');
                    },
                ],
                'urlCreator' => function ($action, requisicao $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
