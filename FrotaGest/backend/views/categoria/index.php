<?php

use common\models\categoria;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\CategoriaSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Categorias';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="categoria-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (Yii::$app->user->can('criarCategoria')): ?>
            <?= Html::a('Criar categoria', ['create'], ['class' => 'btn btn-success']) ?>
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
            'descricao',
            [
                'class' => ActionColumn::className(),
                //cada icone so aparece se o user tiver a permissao
                'visibleButtons' => [
                    'view' => function () {
                        return Yii::$app->user->can('verCategoria');
                    },
                    'update' => function () {
                        return Yii::$app->user->can('editarCategoria');
                    },
                    'delete' => function () {
                        return Yii::$app->user->can('eliminarCategoria');
                    },
                ],
                'urlCreator' => function ($action, categoria $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
