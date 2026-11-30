<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\condutor $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="condutor-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php //escolher a conta de colaborador deste condutor ?>
    <?= $form->field($model, 'utilizador_id')->dropDownList(
        \common\models\condutor::colaboradorList(),
        ['prompt' => 'Escolher conta...']
    ) ?>

    <?= $form->field($model, 'nome')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'n_carta')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'validade_carta')->textInput() ?>

    <?= $form->field($model, 'telefone')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'ativo')->dropDownList(\common\models\condutor::ativoLabels()) ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
