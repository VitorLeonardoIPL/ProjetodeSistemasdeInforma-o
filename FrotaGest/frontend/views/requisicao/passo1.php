<?php

/** @var yii\web\View $this */
/** @var frontend\models\PedidoForm $model */

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = 'Pedir uma viatura';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="requisicao-passo1 container py-5">

    <!-- o titulo ja aparece no banner do layout, por isso nao ha h1 aqui -->
    <?= $this->render('_passos', ['atual' => 1]) ?>

    <h4 class="mb-3">Quando precisa da viatura?</h4>

    <?php $form = ActiveForm::begin(); ?>

    <div class="row g-3">
        <div class="col-md-4">
            <?= $form->field($model, 'data_inicio')->input('date') ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'data_fim')->input('date') ?>
        </div>
    </div>

    <?= Html::submitButton('Seguinte »', ['class' => 'btn btn-primary']) ?>

    <?php ActiveForm::end(); ?>

</div>
