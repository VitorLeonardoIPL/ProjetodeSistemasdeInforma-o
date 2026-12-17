<?php

/** @var yii\web\View $this */
/** @var common\models\viatura $model uma viatura, o ListView chama esta vista uma vez por viatura */

use common\models\viatura;
use yii\helpers\Html;
?>
<div class="card h-100 shadow-sm">

    <?php if ($model->foto): ?>
        <!-- a foto fica em backend/web, por isso o endereco do backend vem do params.php -->
        <?= Html::img(Yii::$app->params['backendUrl'] . '/' . $model->foto, [
            'class' => 'card-img-top',
            'alt' => 'Foto da viatura',
        ]) ?>
    <?php else: ?>
        <!-- sem foto, aparece uma imagem neutra (frontend/web/img/sem-foto.svg) -->
        <?= Html::img('@web/img/sem-foto.svg', ['class' => 'card-img-top', 'alt' => 'Sem foto']) ?>
    <?php endif ?>

    <div class="card-body">
        <h5 class="card-title"><?= Html::encode($model->marca . ' ' . $model->modelo) ?></h5>

        <p class="mb-1">
            <!-- a categoria foi trazida com with() no ViaturaSearch, nao faz mais uma consulta -->
            <span class="badge bg-secondary"><?= Html::encode($model->categoria->nome) ?></span>
            <span class="badge bg-light text-dark"><?= Html::encode($model->combustivel) ?></span>
        </p>
        <p class="mb-1 text-muted"><?= Html::encode($model->matricula) ?></p>

        <!-- estadoLabels() traduz o estado da base de dados para o texto do ecra -->
        <p class="mb-2"><?= Html::encode(viatura::estadoLabels()[$model->estado] ?? $model->estado) ?></p>

        <!-- nl2br(Html::encode()) mostra as quebras de linha sem deixar passar HTML -->
        <p class="card-text"><?= nl2br(Html::encode($model->caracteristicas)) ?></p>
    </div>

    <!-- leva ao detalhe da viatura, onde esta o calendario -->
    <div class="card-footer bg-transparent">
        <?= Html::a('Ver calendário', ['view', 'id' => $model->id], ['class' => 'btn btn-primary btn-sm']) ?>
    </div>
</div>
