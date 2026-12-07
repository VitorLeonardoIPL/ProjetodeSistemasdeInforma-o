<?php

use common\models\manutencao;
use common\models\viatura;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\manutencao $model */
/** @var yii\widgets\ActiveForm $form */

//viaturas para a lista, as removidas nao aparecem
$viaturas = ArrayHelper::map(
    viatura::find()->where(['!=', 'estado', viatura::ESTADO_APAGADA])->orderBy('matricula')->all(),
    'id',
    function ($viatura) {
        return $viatura->matricula . ' - ' . $viatura->marca . ' ' . $viatura->modelo;
    }
);
?>

<div class="manutencao-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'viatura_id')->dropDownList($viaturas, ['prompt' => 'Escolha a viatura']) ?>

    <?= $form->field($model, 'data')->input('date') ?>

    <?= $form->field($model, 'tipo')->dropDownList(manutencao::tipoList(), ['prompt' => 'Escolha o tipo']) ?>

    <?= $form->field($model, 'km')->input('number', ['min' => 0]) ?>

    <?= $form->field($model, 'horas_trabalho')->input('number', ['min' => 0, 'step' => '0.5']) ?>

    <?= $form->field($model, 'descricao')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Registar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
