<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\requisicao $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Requisições', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="requisicao-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'utilizador_id',
            'categoria_id',
            'data_inicio',
            'data_fim',
            'destino',
            'link_trajeto:ntext',
            'motivo',
            'estado',
            'motivo_recusa',
            'data_pedido',
        ],
    ]) ?>

</div>
