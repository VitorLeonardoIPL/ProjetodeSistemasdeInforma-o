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

    <?php //multipart para o form poder enviar ficheiros ?>
    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <?php //lista com as categorias da BD, mostra o nome e grava o id ?>
    <?= $form->field($model, 'categoria_id')->dropDownList(
        ArrayHelper::map(categoria::find()->orderBy('nome')->all(), 'id', 'nome'),
        ['prompt' => 'Escolher categoria...']
    ) ?>

    <?= $form->field($model, 'matricula')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'marca')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'modelo')->textInput(['maxlength' => true]) ?>

    <?php //combustivel escolhido de uma lista ?>
    <?= $form->field($model, 'combustivel')->dropDownList(\common\models\viatura::combustivelList(), ['prompt' => 'Escolher combustível...']) ?>

    <?= $form->field($model, 'caracteristicas')->textarea(['rows' => 6]) ?>

    <?php //mostrar a foto atual, se ja tiver ?>
    <?php if ($model->foto): ?>
        <p><?= Html::img('@web/' . $model->foto, ['width' => 200, 'alt' => 'Foto da viatura']) ?></p>
    <?php endif; ?>

    <?= $form->field($model, 'imageFile')->fileInput(['accept' => 'image/png, image/jpeg']) ?>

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

    <?= $form->field($model, 'calendar_id')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
