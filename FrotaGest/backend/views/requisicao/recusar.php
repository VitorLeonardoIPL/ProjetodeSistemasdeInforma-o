<?php

use backend\models\RecusaForm;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\requisicao $requisicao */
/** @var backend\models\RecusaForm $model */

$this->title = 'Recusar pedido ' . $requisicao->id;
$this->params['breadcrumbs'][] = ['label' => 'Requisições', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="requisicao-recusar">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php //dados do pedido, so para consultar ?>
    <?= DetailView::widget([
        'model' => $requisicao,
        'attributes' => [
            [
                'attribute' => 'utilizador_id',
                'value' => $requisicao->utilizador->username,
            ],
            [
                'attribute' => 'categoria_id',
                'value' => $requisicao->categoria->nome,
            ],
            'data_inicio',
            'data_fim',
            'destino',
            'motivo',
        ],
    ]) ?>

    <?php $form = ActiveForm::begin(); ?>

    <?php //escolher o motivo da lista ?>
    <?= $form->field($model, 'motivo')->dropDownList(RecusaForm::motivoList(), ['prompt' => 'Escolher motivo...']) ?>

    <?= $form->field($model, 'detalhe')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Recusar pedido', ['class' => 'btn btn-danger']) ?>
        <?= Html::a('Cancelar', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
