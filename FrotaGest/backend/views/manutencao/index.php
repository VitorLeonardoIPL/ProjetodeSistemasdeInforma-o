<?php

use common\models\categoria;
use common\models\viatura;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\ViaturaSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Manutenções';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="manutencao-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (Yii::$app->user->can('registarManutencao')): ?>
            <?= Html::a('Nova intervenção', ['create'], ['class' => 'btn btn-success']) ?>
        <?php endif; ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'matricula',
            'marca',
            'modelo',
            //mostrar o nome da categoria em vez do id
            [
                'attribute' => 'categoria_id',
                'value' => function ($model) {
                    return $model->categoria->nome;
                },
                'filter' => ArrayHelper::map(categoria::find()->orderBy('nome')->all(), 'id', 'nome'),
            ],
            [
                'attribute' => 'estado',
                'value' => function ($model) {
                    return viatura::estadoLabels()[$model->estado] ?? $model->estado;
                },
                'filter' => viatura::estadoLabels(),
            ],
            [
                'class' => ActionColumn::className(),
                'template' => '{historico} {nova}',
                'buttons' => [
                    'historico' => function ($url, $model) {
                        return Html::a('Histórico', ['historico', 'viatura_id' => $model->id], ['class' => 'btn btn-sm btn-primary']);
                    },
                    'nova' => function ($url, $model) {
                        return Html::a('Nova intervenção', ['create', 'viatura_id' => $model->id], ['class' => 'btn btn-sm btn-success']);
                    },
                ],
                //cada botao so aparece a quem tem a permissao
                'visibleButtons' => [
                    'historico' => function () {
                        return Yii::$app->user->can('verHistoricoManutencoes');
                    },
                    //nas viaturas removidas nao se registam intervencoes
                    'nova' => function ($model) {
                        return Yii::$app->user->can('registarManutencao') && $model->estado != viatura::ESTADO_APAGADA;
                    },
                ],
            ],
        ],
    ]); ?>

</div>
