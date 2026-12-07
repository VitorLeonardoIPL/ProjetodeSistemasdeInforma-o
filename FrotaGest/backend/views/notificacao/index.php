<?php

use common\models\notificacao;
use yii\grid\GridView;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var backend\models\NotificacaoSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Notificações';
$this->params['breadcrumbs'][] = $this->title;

$porLer = notificacao::contarPorLer(Yii::$app->user->id);
?>
<div class="notificacao-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>Por ler: <b><?= Html::encode($porLer) ?></b></p>

    <p>
        <?= Html::a('Todas', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        <?= Html::a('Só por ler', ['index', 'NotificacaoSearch[lida]' => 0], ['class' => 'btn btn-outline-primary']) ?>
        <?php //e um POST porque altera dados ?>
        <?= Html::a('Marcar todas como lidas', ['marcar-lidas'], ['class' => 'btn btn-success', 'data-method' => 'post']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'data_envio',
            [
                'attribute' => 'tipo',
                'value' => function ($model) {
                    return notificacao::tipoLabels()[$model->tipo] ?? $model->tipo;
                },
                'filter' => notificacao::tipoLabels(),
            ],
            'titulo',
            'mensagem',
            [
                'attribute' => 'lida',
                'value' => function ($model) {
                    return $model->lida ? 'Sim' : 'Não';
                },
                'filter' => [0 => 'Não', 1 => 'Sim'],
            ],
            //link para o pedido, se a notificacao for de um pedido
            [
                'label' => 'Pedido',
                'format' => 'raw',
                'value' => function ($model) {
                    if (!$model->requisicao_id || !Yii::$app->user->can('verRequisicao')) {
                        return '-';
                    }

                    return Html::a('Abrir', ['/requisicao/view', 'id' => $model->requisicao_id]);
                },
            ],
        ],
    ]); ?>

</div>
