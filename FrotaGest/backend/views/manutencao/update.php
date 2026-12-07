<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\manutencao $model */

$this->title = 'Trabalho feito';
$this->params['breadcrumbs'][] = ['label' => 'Manutenções', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => 'Intervenção ' . $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="manutencao-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <!--lembrar o que era para fazer-->
    <p><?= Html::encode($model->viatura->matricula . ' - ' . $model->tipo . ': ' . $model->descricao) ?></p>

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'trabalho_feito')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'horas_trabalho')->input('number', ['min' => 0, 'step' => '0.5']) ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
