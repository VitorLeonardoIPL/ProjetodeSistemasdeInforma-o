<?php

/** @var yii\web\View $this */
/** @var array $dados o que ficou na sessao nos passos 1 a 3 */
/** @var common\models\categoria|null $categoria */

use yii\helpers\Html;

$this->title = 'Pedir uma viatura';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="requisicao-passo4 container py-5">

    <!-- o titulo ja aparece no banner do layout, por isso nao ha h1 aqui -->
    <?= $this->render('_passos', ['atual' => 4]) ?>

    <h4 class="mb-3">Confirme o pedido</h4>

    <!-- resumo do que foi escrito; tudo passa por Html::encode -->
    <table class="table table-bordered mb-4">
        <tr><th style="width: 30%">Datas</th><td><?= Html::encode($dados['data_inicio']) ?> a <?= Html::encode($dados['data_fim']) ?></td></tr>
        <tr><th>Categoria</th><td><?= Html::encode($categoria ? $categoria->nome : '') ?></td></tr>
        <tr><th>Destino</th><td><?= Html::encode($dados['destino'] ?? '') ?></td></tr>
        <tr><th>Motivo</th><td><?= Html::encode($dados['motivo']) ?></td></tr>
        <tr><th>Trajeto (Google Maps)</th><td><?= Html::encode($dados['link_trajeto'] ?? '') ?></td></tr>
    </table>

    <!-- so este botao grava o pedido, e tem de ser POST -->
    <?= Html::a('« Anterior', ['create', 'passo' => 3], ['class' => 'btn btn-outline-secondary']) ?>
    <?= Html::beginForm(['create', 'passo' => 4], 'post', ['class' => 'd-inline']) ?>
    <?= Html::submitButton('Confirmar pedido', ['class' => 'btn btn-primary']) ?>
    <?= Html::endForm() ?>

</div>
