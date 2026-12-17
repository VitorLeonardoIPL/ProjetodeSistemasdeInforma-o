<?php

/** @var yii\web\View $this */
/** @var frontend\models\PedidoForm $model */

use common\models\categoria;
use yii\bootstrap5\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

$this->title = 'Pedir uma viatura';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="requisicao-passo2 container py-5">

    <!-- o titulo ja aparece no banner do layout, por isso nao ha h1 aqui -->
    <?= $this->render('_passos', ['atual' => 2]) ?>

    <h4 class="mb-3">Que tipo de viatura?</h4>

    <?php $form = ActiveForm::begin(); ?>

    <div class="row g-3">
        <div class="col-md-4">
            <!-- as categorias vem da base de dados: id => nome -->
            <?= $form->field($model, 'categoria_id')->dropDownList(
                ArrayHelper::map(categoria::find()->orderBy('nome')->all(), 'id', 'nome'),
                ['prompt' => 'Escolha uma categoria']
            ) ?>
        </div>
    </div>

    <?= Html::a('« Anterior', ['create', 'passo' => 1], ['class' => 'btn btn-outline-secondary']) ?>
    <?= Html::submitButton('Seguinte »', ['class' => 'btn btn-primary']) ?>

    <?php ActiveForm::end(); ?>

</div>
