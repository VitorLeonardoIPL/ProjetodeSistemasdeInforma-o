<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\viatura $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Viaturas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="viatura-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (Yii::$app->user->can('editarViatura')): ?>
            <?= Html::a('Editar', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php endif; ?>
        <?php if (Yii::$app->user->can('eliminarViatura') && $model->estado != \common\models\viatura::ESTADO_APAGADA): ?>
            <?= Html::a('Remover', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Remover esta viatura? Fica com o estado Removida (para a reativar, edita o Estado).',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'categoria_id',
                'value' => $model->categoria->nome,
            ],
            'matricula',
            'marca',
            'modelo',
            'combustivel',
            'caracteristicas:ntext',
            //mostrar a imagem em vez do caminho
            [
                'attribute' => 'foto',
                'format' => 'raw',
                'value' => $model->foto ? Html::img('@web/' . $model->foto, ['width' => 300, 'alt' => 'Foto da viatura']) : null,
            ],
            'qr_code',
            [
                'attribute' => 'estado',
                'value' => \common\models\viatura::estadoLabels()[$model->estado] ?? $model->estado,
            ],
            'km_atual',
        ],
    ]) ?>

</div>
