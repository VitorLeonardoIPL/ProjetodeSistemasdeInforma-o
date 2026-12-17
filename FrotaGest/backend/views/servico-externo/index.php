<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var backend\models\CalendarForm $model */
/** @var common\models\servico_externo|null $servico */

$this->title = 'Serviços externos';
$this->params['breadcrumbs'][] = $this->title;

//email da conta de servico (nao e segredo, serve para partilhar os calendarios com ela)
//a chave privada nunca se mostra
$email = null;
if ($servico && $servico->credenciais) {
    $ficheiro = Yii::getAlias('@backend/runtime/') . $servico->credenciais;
    if (is_file($ficheiro)) {
        $conta = json_decode(file_get_contents($ficheiro), true);
        $email = $conta['client_email'] ?? null;
    }
}
?>
<div class="servico-externo-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <h3>Google Calendar</h3>

    <p>
        <b>Estado:</b>
        <?php if ($servico && $servico->ativo): ?>
            <span class="text-success">Ligado</span>
        <?php else: ?>
            <span class="text-danger">Não ligado (ou ainda sem teste)</span>
        <?php endif; ?>
    </p>
    <p><b>Conta de serviço:</b> <?= $email ? Html::encode($email) : 'sem credenciais carregadas' ?></p>
    <?php if ($servico && $servico->atualizado_em): ?>
        <p><b>Última atualização:</b> <?= Html::encode($servico->atualizado_em) ?>
            <?= $servico->atualizadoPor ? ' por ' . Html::encode($servico->atualizadoPor->username) : '' ?></p>
    <?php endif; ?>

    <p>
        <?= Html::a('Testar ligação', ['testar'], ['class' => 'btn btn-primary', 'data' => ['method' => 'post']]) ?>
    </p>

    <h4>Atualizar as credenciais</h4>

    <p>Carrega o ficheiro JSON da conta de serviço (descarregado da Google Cloud Console). A chave não é mostrada nem fica numa pasta pública.</p>

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <?= $form->field($model, 'ficheiro')->fileInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
