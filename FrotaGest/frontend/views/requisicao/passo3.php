<?php

/** @var yii\web\View $this */
/** @var frontend\models\PedidoForm $model */

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = 'Pedir uma viatura';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="requisicao-passo3 container py-5">

    <!-- o titulo ja aparece no banner do layout, por isso nao ha h1 aqui -->
    <?= $this->render('_passos', ['atual' => 3]) ?>

    <h4 class="mb-3">Para onde vai e porquê?</h4>

    <?php $form = ActiveForm::begin(); ?>

    <div class="row g-3">
        <div class="col-md-6">
            <?= $form->field($model, 'destino')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'link_trajeto')->textInput(['placeholder' => 'https://maps.google.com/...']) ?>
        </div>
        <div class="col-md-12">
            <?= $form->field($model, 'motivo')->textarea(['rows' => 3, 'maxlength' => true]) ?>
        </div>
    </div>

    <?= Html::a('« Anterior', ['create', 'passo' => 2], ['class' => 'btn btn-outline-secondary']) ?>
    <?= Html::submitButton('Seguinte »', ['class' => 'btn btn-primary']) ?>

    <?php ActiveForm::end(); ?>

</div>
