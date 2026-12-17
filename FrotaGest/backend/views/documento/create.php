<?php

use common\models\anexo;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\anexo $model */
/** @var common\models\viatura $viatura */

$this->title = 'Registar documento';
$this->params['breadcrumbs'][] = ['label' => 'Viaturas', 'url' => ['viatura/index']];
$this->params['breadcrumbs'][] = ['label' => $viatura->matricula, 'url' => ['viatura/view', 'id' => $viatura->id]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="documento-create">

    <h1><?= Html::encode($this->title) ?> - <?= Html::encode($viatura->matricula) ?></h1>

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <?= $form->field($model, 'tipo')->dropDownList(anexo::tipoLabels(), ['prompt' => 'Escolhe o tipo']) ?>

    <?= $form->field($model, 'data_validade')->input('date') ?>

    <?= $form->field($model, 'ficheiroUpload')->fileInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
