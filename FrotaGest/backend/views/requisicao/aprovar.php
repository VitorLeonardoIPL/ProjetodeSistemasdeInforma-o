<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\requisicao $requisicao */
/** @var common\models\atribuicao $model */
/** @var array $viaturas */

$this->title = 'Aprovar pedido ' . $requisicao->id;
$this->params['breadcrumbs'][] = ['label' => 'Requisições', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="requisicao-aprovar">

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

    <?php if (empty($viaturas)): ?>
        <div class="alert alert-warning">Não há viaturas livres nesta categoria para estas datas.</div>
    <?php else: ?>

        <?php $form = ActiveForm::begin(); ?>

        <?php //so aparecem as viaturas livres da categoria pedida ?>
        <?= $form->field($model, 'viatura_id')->dropDownList($viaturas, ['prompt' => 'Escolher viatura...']) ?>

        <div class="form-group">
            <?= Html::submitButton('Aprovar e atribuir', ['class' => 'btn btn-success']) ?>
            <?= Html::a('Cancelar', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>

        <?php ActiveForm::end(); ?>

    <?php endif; ?>

</div>
