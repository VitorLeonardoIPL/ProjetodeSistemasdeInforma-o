<?php

use common\models\condutor;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\CondutorSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Condutores';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="condutor-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (Yii::$app->user->can('criarCondutor')): ?>
            <?= Html::a('Criar condutor', ['create'], ['class' => 'btn btn-success']) ?>
        <?php endif; ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'nome',
            //mostrar o username da conta, os antigos podem ainda nao ter
            [
                'attribute' => 'utilizador_id',
                'value' => function ($model) {
                    return $model->utilizador ? $model->utilizador->username : null;
                },
            ],
            'n_carta',
            'validade_carta',
            'telefone',
            [
                'attribute' => 'ativo',
                'value' => function ($model) {
                    return condutor::ativoLabels()[$model->ativo];
                },
                'filter' => condutor::ativoLabels(),
            ],
            [
                'class' => ActionColumn::className(),
                'buttons' => [
                    //icone do lixo - so marca como removido
                    'delete' => function ($url, $model) {
                        return Html::a('<i class="fas fa-trash"></i>', $url, [
                            'title' => 'Remover (soft delete)',
                            'data-method' => 'post',
                            'data-confirm' => 'Remover este condutor? Fica com o estado Removido (para o reativar, edita o Estado).',
                        ]);
                    },
                ],
                //cada icone so aparece se o user tiver essa permissao
                'visibleButtons' => [
                    'view' => function () {
                        return Yii::$app->user->can('verCondutor');
                    },
                    'update' => function () {
                        return Yii::$app->user->can('editarCondutor');
                    },
                    'delete' => function ($model) {
                        return Yii::$app->user->can('eliminarCondutor') && $model->ativo != condutor::REMOVIDO;
                    },
                ],
                'urlCreator' => function ($action, condutor $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
