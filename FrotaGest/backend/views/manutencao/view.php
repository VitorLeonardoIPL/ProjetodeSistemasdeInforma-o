<?php

use common\models\manutencao;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\manutencao $model */

$this->title = 'Intervenção ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Manutenções', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->viatura->matricula, 'url' => ['historico', 'viatura_id' => $model->viatura_id]];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="manutencao-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if ($model->estado == manutencao::ESTADO_EM_CURSO && Yii::$app->user->can('editarManutencao')): ?>
            <?= Html::a('Trabalho feito', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php endif; ?>
        <?php if ($model->estado == manutencao::ESTADO_EM_CURSO && Yii::$app->user->can('concluirManutencao')): ?>
            <?= Html::a('Concluir', ['concluir', 'id' => $model->id], [
                'class' => 'btn btn-success',
                'data' => [
                    'confirm' => 'Concluir esta intervenção?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            [
                'attribute' => 'viatura_id',
                'value' => $model->viatura->matricula . ' - ' . $model->viatura->marca . ' ' . $model->viatura->modelo,
            ],
            'data',
            'tipo',
            'km',
            'horas_trabalho',
            'descricao',
            [
                'attribute' => 'tecnico_id',
                'value' => $model->tecnico ? $model->tecnico->username : null,
            ],
            [
                'attribute' => 'estado',
                'value' => manutencao::estadoLabels()[$model->estado] ?? $model->estado,
            ],
            'trabalho_feito:ntext',
        ],
    ]) ?>

</div>
