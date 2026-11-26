<?php

use common\models\viatura;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\ViaturaSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Viaturas';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="viatura-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Criar viatura', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'categoria_id',
            'matricula',
            'marca',
            'modelo',
            //'combustivel',
            //'caracteristicas:ntext',
            //'foto',
            //'qr_code',
            [
                'attribute' => 'estado',
                'value' => function ($model) {
                    return viatura::estadoLabels()[$model->estado] ?? $model->estado;
                },
                'filter' => viatura::estadoLabels(),
            ],
            //'km_atual',
            [
                'class' => ActionColumn::className(),
                'template' => '{view} {update} {delete}',
                'urlCreator' => function ($action, viatura $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                },
                'buttons' => [
                    //soft delete: so aparece nas viaturas que ainda nao estao apagadas
                    'delete' => function ($url, $model) {
                        return Html::a('<i class="fas fa-trash"></i>', $url, [
                            'title' => 'Apagar (soft delete)',
                            'data-method' => 'post',
                            'data-confirm' => 'Apagar esta viatura? Fica com o estado Apagada (para a reativar, edita o Estado).',
                        ]);
                    },
                ],
                'visibleButtons' => [
                    'delete' => function ($model) {
                        return $model->estado != viatura::ESTADO_APAGADA;
                    },
                ],
            ],
        ],
    ]); ?>


</div>
