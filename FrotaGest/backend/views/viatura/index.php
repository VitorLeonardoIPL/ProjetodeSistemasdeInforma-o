<?php

use common\models\categoria;
use common\models\viatura;
use yii\helpers\ArrayHelper;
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
        <?php if (Yii::$app->user->can('criarViatura')): ?>
            <?= Html::a('Criar viatura', ['create'], ['class' => 'btn btn-success']) ?>
        <?php endif; ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            //mostrar o nome da categoria em vez do id
            [
                'attribute' => 'categoria_id',
                'value' => function ($model) {
                    return $model->categoria->nome;
                },
                'filter' => ArrayHelper::map(categoria::find()->orderBy('nome')->all(), 'id', 'nome'),
            ],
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
                    //icone do lixo - so aparece se a viatura ainda nao estiver removida
                    'delete' => function ($url, $model) {
                        return Html::a('<i class="fas fa-trash"></i>', $url, [
                            'title' => 'Remover (soft delete)',
                            'data-method' => 'post',
                            'data-confirm' => 'Remover esta viatura? Fica com o estado Removida (para a reativar, edita o Estado).',
                        ]);
                    },
                ],
                //cada icone so aparece se o user tiver essa permissao
                'visibleButtons' => [
                    'view' => function () {
                        return Yii::$app->user->can('verViatura');
                    },
                    'update' => function () {
                        return Yii::$app->user->can('editarViatura');
                    },
                    'delete' => function ($model) {
                        return Yii::$app->user->can('eliminarViatura') && $model->estado != viatura::ESTADO_APAGADA;
                    },
                ],
            ],
        ],
    ]); ?>


</div>
