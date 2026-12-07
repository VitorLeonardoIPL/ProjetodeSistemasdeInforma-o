<?php

use common\models\log_auditoria;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\log_auditoria $model */

$this->title = 'Registo ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="log-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'data_hora',
            [
                'attribute' => 'utilizador_id',
                'value' => $model->utilizador ? $model->utilizador->username : 'Sistema',
            ],
            [
                'attribute' => 'canal',
                'value' => log_auditoria::canalLabels()[$model->canal] ?? $model->canal,
            ],
            [
                'attribute' => 'nivel',
                'value' => log_auditoria::nivelLabels()[$model->nivel] ?? $model->nivel,
            ],
            'acao',
            'tabela_afetada',
            'registo_id',
            'detalhe',
        ],
    ]) ?>

</div>
