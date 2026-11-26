<?php

use backend\models\UserForm;
use common\models\User;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var backend\models\UserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Utilizadores';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (Yii::$app->session->hasFlash('error')): ?>
        <div class="alert alert-danger"><?= Html::encode(Yii::$app->session->getFlash('error')) ?></div>
    <?php endif; ?>

    <p>
        <?php if (Yii::$app->user->can('criarUtilizador')): ?>
            <?= Html::a('Criar utilizador', ['create'], ['class' => 'btn btn-success']) ?>
        <?php endif; ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'username',
            'email',
            [
                'attribute' => 'role',
                'label' => 'Role',
                //o role vem do RBAC (metodo getRole do User)
                'value' => function ($model) {
                    return $model->getRole();
                },
                'filter' => UserForm::roleList(),
            ],
            [
                'attribute' => 'status',
                'value' => function ($model) {
                    return User::statusLabels()[$model->status];
                },
                'filter' => User::statusLabels(),
            ],
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view} {update} {delete}',
                'buttons' => [
                    //icone do lixo - so aparece se a conta ainda nao estiver removida
                    'delete' => function ($url, $model) {
                        return Html::a('<i class="fas fa-trash"></i>', Url::to(['delete', 'id' => $model->id]), [
                            'title' => 'Remover (soft delete)',
                            'data-method' => 'post',
                            'data-confirm' => 'Remover este utilizador? A conta fica com o estado Removido (para a reativar, edita o Estado).',
                        ]);
                    },
                ],
                //cada icone so aparece se o user tiver essa permissao
                'visibleButtons' => [
                    'view' => function () {
                        return Yii::$app->user->can('verUtilizador');
                    },
                    'update' => function () {
                        return Yii::$app->user->can('editarUtilizador');
                    },
                    'delete' => function ($model) {
                        return Yii::$app->user->can('eliminarUtilizador') && $model->status != User::STATUS_DELETED;
                    },
                ],
            ],
        ],
    ]); ?>

</div>
