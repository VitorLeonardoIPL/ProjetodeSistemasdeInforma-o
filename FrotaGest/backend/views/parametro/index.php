<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var backend\models\ParametroForm $model */

$this->title = 'Parâmetros gerais';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="parametro-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>Os valores gravados aplicam-se de imediato.</p>

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'requisicao_antecedencia_min_dias')->textInput()->hint('Entre 0 e 30.') ?>

    <?= $form->field($model, 'requisicao_duracao_max_dias')->textInput()->hint('Entre 1 e 365.') ?>

    <?= $form->field($model, 'viatura_parada_dias')->textInput()->hint('Entre 1 e 365.') ?>

    <?= $form->field($model, 'sessao_expiracao_min')->textInput()->hint('Entre 5 e 1440.') ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
