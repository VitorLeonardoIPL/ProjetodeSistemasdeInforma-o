<?php

use common\models\User;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\User $model */

$this->title = $model->username;
$this->params['breadcrumbs'][] = ['label' => 'Utilizadores', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (Yii::$app->user->can('editarUtilizador')): ?>
            <?= Html::a('Editar', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php endif; ?>
        <?php if (Yii::$app->user->can('redefinirPassword') && $model->status == User::STATUS_ACTIVE): ?>
            <?= Html::a('Enviar redefinição da palavra-passe', ['redefinir-password', 'id' => $model->id], [
                'class' => 'btn btn-warning',
                'data' => [
                    'confirm' => 'Enviar um email a ' . $model->email . ' para escolher uma palavra-passe nova?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
        <?php if (Yii::$app->user->can('eliminarUtilizador') && $model->status != User::STATUS_DELETED): ?>
            <?= Html::a('Remover', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Remover este utilizador? A conta fica com o estado Removido (para a reativar, edita o Estado).',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'username',
            'email',
            [
                'label' => 'Role',
                'value' => $model->getRole(),
            ],
            [
                'attribute' => 'status',
                'value' => User::statusLabels()[$model->status],
            ],
            'created_at:datetime',
            'updated_at:datetime',
        ],
    ]) ?>

</div>
