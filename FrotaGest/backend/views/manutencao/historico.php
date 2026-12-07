<?php

use common\models\manutencao;
use common\models\User;
use common\models\viatura as ModeloViatura;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var common\models\viatura $viatura */
/** @var backend\models\ManutencaoSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Histórico da viatura ' . $viatura->matricula;
$this->params['breadcrumbs'][] = ['label' => 'Manutenções', 'url' => ['index']];
$this->params['breadcrumbs'][] = $viatura->matricula;
?>
<div class="manutencao-historico">

    <h1><?= Html::encode($this->title) ?></h1>

    <p><?= Html::encode($viatura->marca . ' ' . $viatura->modelo) ?> — <?= Html::encode(ModeloViatura::estadoLabels()[$viatura->estado] ?? $viatura->estado) ?></p>

    <p>
        <?php if (Yii::$app->user->can('registarManutencao') && $viatura->estado != ModeloViatura::ESTADO_APAGADA): ?>
            <?= Html::a('Nova intervenção', ['create', 'viatura_id' => $viatura->id], ['class' => 'btn btn-success']) ?>
        <?php endif; ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'data',
            [
                'attribute' => 'tipo',
                'filter' => manutencao::tipoList(),
            ],
            'km',
            'horas_trabalho',
            //mostrar o username do tecnico em vez do id
            [
                'attribute' => 'tecnico_id',
                'value' => function ($model) {
                    return $model->tecnico ? $model->tecnico->username : '-';
                },
                'filter' => ArrayHelper::map(User::find()->orderBy('username')->all(), 'id', 'username'),
            ],
            [
                'attribute' => 'estado',
                'value' => function ($model) {
                    return manutencao::estadoLabels()[$model->estado] ?? $model->estado;
                },
                'filter' => manutencao::estadoLabels(),
            ],
            [
                'class' => ActionColumn::className(),
                'template' => '{view} {trabalho} {concluir}',
                'urlCreator' => function ($action, manutencao $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                },
                'buttons' => [
                    'trabalho' => function ($url, $model) {
                        return Html::a('Trabalho feito', ['update', 'id' => $model->id], ['class' => 'btn btn-sm btn-primary']);
                    },
                    'concluir' => function ($url) {
                        return Html::a('Concluir', $url, [
                            'class' => 'btn btn-sm btn-success',
                            'data-method' => 'post',
                            'data-confirm' => 'Concluir esta intervenção?',
                        ]);
                    },
                ],
                //so nas que estao em curso e a quem tem a permissao
                'visibleButtons' => [
                    'view' => function () {
                        return Yii::$app->user->can('verHistoricoManutencoes');
                    },
                    'trabalho' => function ($model) {
                        return $model->estado == manutencao::ESTADO_EM_CURSO && Yii::$app->user->can('editarManutencao');
                    },
                    'concluir' => function ($model) {
                        return $model->estado == manutencao::ESTADO_EM_CURSO && Yii::$app->user->can('concluirManutencao');
                    },
                ],
            ],
        ],
    ]); ?>

</div>
