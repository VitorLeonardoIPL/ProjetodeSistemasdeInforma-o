<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\condutor $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Condutores', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="condutor-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (Yii::$app->user->can('editarCondutor')): ?>
            <?= Html::a('Editar', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php endif; ?>
        <?php if (Yii::$app->user->can('eliminarCondutor') && $model->ativo != \common\models\condutor::REMOVIDO): ?>
            <?= Html::a('Remover', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Remover este condutor? Fica com o estado Removido (para o reativar, edita o Estado).',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'nome',
            [
                'attribute' => 'utilizador_id',
                'value' => $model->utilizador ? $model->utilizador->username : null,
            ],
            'n_carta',
            'validade_carta',
            'telefone',
            [
                'attribute' => 'ativo',
                'value' => \common\models\condutor::ativoLabels()[$model->ativo],
            ],
        ],
    ]) ?>

</div>
