<?php

/** @var yii\web\View $this */
/** @var frontend\models\ViaturaSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

use common\models\categoria;
use common\models\viatura;
use yii\bootstrap5\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ListView;

$this->title = 'Catálogo de viaturas';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="catalogo-index container py-5">

    <!-- o titulo ja aparece no banner do layout, por isso nao ha h1 aqui -->

    <!-- filtros: vao por GET no URL, assim a pesquisa pode ser partilhada e o paginador mantem-na -->
    <!-- sem validacao no browser: quem valida as datas e o ViaturaSearch, no servidor -->
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'enableClientValidation' => false,
    ]); ?>

    <div class="row g-3 mb-2">
        <div class="col-md-4">
            <?= $form->field($searchModel, 'pesquisa')->textInput(['placeholder' => 'Marca, modelo ou matrícula']) ?>
        </div>
        <div class="col-md-4">
            <!-- as categorias vem da base de dados: id => nome -->
            <?= $form->field($searchModel, 'categoria_id')->dropDownList(
                ArrayHelper::map(categoria::find()->orderBy('nome')->all(), 'id', 'nome'),
                ['prompt' => 'Todas']
            ) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($searchModel, 'combustivel')->dropDownList(
                viatura::combustivelList(),
                ['prompt' => 'Todos']
            ) ?>
        </div>
    </div>

    <!-- periodo: input type=date do browser, que ja envia AAAA-MM-DD -->
    <div class="row g-3 align-items-start mb-4">
        <div class="col-md-4">
            <?= $form->field($searchModel, 'data_inicio')->input('date') ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($searchModel, 'data_fim')->input('date') ?>
        </div>
        <div class="col-md-4 pt-4">
            <?= Html::submitButton('Pesquisar', ['class' => 'btn btn-primary mt-2']) ?>
            <?= Html::a('Limpar', ['index'], ['class' => 'btn btn-outline-secondary mt-2']) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

    <?php
    //o periodo so conta se as duas datas estiverem certas (o ViaturaSearch ja validou)
    $comPeriodo = $searchModel->data_inicio && $searchModel->data_fim && !$searchModel->hasErrors();
    //com periodo, o total da lista e o numero de viaturas livres nesse periodo
    $resumo = $comPeriodo
        ? 'A mostrar {count} de {totalCount} viaturas disponíveis entre '
            . Html::encode($searchModel->data_inicio) . ' e ' . Html::encode($searchModel->data_fim) . '.'
        : 'A mostrar {count} de {totalCount} viaturas.';
    ?>

    <!-- a lista: cada viatura e desenhada pela vista parcial _viatura.php -->
    <?= ListView::widget([
        'dataProvider' => $dataProvider,
        'itemView' => '_viatura',
        //o summary diz quantas viaturas foram encontradas; os cartoes ficam numa linha do Bootstrap
        'layout' => "{summary}\n<div class=\"row g-4 mt-1\">{items}</div>\n{pager}",
        'summary' => $resumo,
        'emptyText' => 'Não há viaturas com estes filtros.',
        'itemOptions' => ['class' => 'col-md-6 col-lg-4'],
    ]) ?>

</div>
