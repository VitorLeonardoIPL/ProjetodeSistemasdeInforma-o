<?php

use common\models\categoria;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\viatura $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="viatura-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php //lista com as categorias da BD, mostra o nome e grava o id ?>
    <?= $form->field($model, 'categoria_id')->dropDownList(
        ArrayHelper::map(categoria::find()->orderBy('nome')->all(), 'id', 'nome'),
        ['prompt' => 'Escolher categoria...']
    ) ?>

    <?= $form->field($model, 'matricula')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'marca')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'modelo')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'combustivel')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'caracteristicas')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'foto')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'qr_code')->textInput(['maxlength' => true]) ?>

    <?php
    $estados = \common\models\viatura::estadoLabels();
    //quem nao tem permissao para eliminar nao ve a opcao Removida
    if (!Yii::$app->user->can('eliminarViatura') && $model->estado != \common\models\viatura::ESTADO_APAGADA) {
        unset($estados[\common\models\viatura::ESTADO_APAGADA]);
    }
    ?>
    <?= $form->field($model, 'estado')->dropDownList($estados) ?>

    <?= $form->field($model, 'km_atual')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
