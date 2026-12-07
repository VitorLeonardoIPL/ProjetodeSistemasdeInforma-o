<?php

use backend\models\PermissaoForm;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var backend\models\PermissaoForm $model */

$this->title = 'Permissões do role ' . $model->role;
$this->params['breadcrumbs'][] = ['label' => 'Permissões por role', 'url' => ['index']];
$this->params['breadcrumbs'][] = $model->role;
?>
<div class="permissao-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>As permissões de administração e o acesso ao back-office não se mudam aqui.</p>

    <?php $form = ActiveForm::begin(); ?>

    <!--uma caixa por permissao, cada uma na sua linha-->
    <?= $form->field($model, 'permissoes')->checkboxList(PermissaoForm::permissaoList(), ['separator' => '<br>']) ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
