<?php

use common\models\requisicao;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\requisicao $model */

$this->title = 'Requisição ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Requisições', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="requisicao-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php //os botoes so aparecem nos pendentes e a quem tem a permissao ?>
    <?php if ($model->estado == requisicao::ESTADO_PENDENTE): ?>
        <p>
            <?php if (Yii::$app->user->can('aprovarRequisicao') && Yii::$app->user->can('atribuirViatura')): ?>
                <?= Html::a('Aprovar', ['aprovar', 'id' => $model->id], ['class' => 'btn btn-success']) ?>
            <?php endif; ?>
            <?php if (Yii::$app->user->can('recusarRequisicao')): ?>
                <?= Html::a('Recusar', ['recusar', 'id' => $model->id], ['class' => 'btn btn-danger']) ?>
            <?php endif; ?>
        </p>
    <?php endif; ?>

    <?php //aprovado mas sem evento no calendario, da para tentar outra vez ?>
    <?php if ($model->estado == requisicao::ESTADO_APROVADA && $model->atribuicao && !$model->atribuicao->evento_id
        && Yii::$app->user->can('aprovarRequisicao')): ?>
        <p>
            <?= Html::a('Enviar para o calendário', ['sincronizar', 'id' => $model->id], [
                'class' => 'btn btn-warning',
                'data' => ['method' => 'post'],
            ]) ?>
        </p>
    <?php endif; ?>

    <h4>Pedido</h4>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            //mostrar os nomes em vez dos ids
            [
                'attribute' => 'utilizador_id',
                'label' => 'Colaborador',
                'value' => $model->utilizador->username,
            ],
            [
                'attribute' => 'categoria_id',
                'value' => $model->categoria->nome,
            ],
            [
                'attribute' => 'estado',
                'value' => requisicao::estadoLabels()[$model->estado] ?? $model->estado,
            ],
            'data_inicio',
            'data_fim',
            [
                'label' => 'Duração',
                'value' => $model->duracao . ' dia(s)',
            ],
            'destino',
            'link_trajeto:ntext',
            'motivo',
            //so aparece nos recusados
            [
                'attribute' => 'motivo_recusa',
                'visible' => $model->estado == requisicao::ESTADO_RECUSADA,
            ],
            'data_pedido',
        ],
    ]) ?>

    <?php //so ha utilizacao depois de o pedido ter viatura atribuida ?>
    <?php if ($model->atribuicao): ?>

        <h4>Utilização</h4>

        <?= DetailView::widget([
            'model' => $model,
            'attributes' => [
                [
                    'label' => 'Viatura',
                    'value' => $model->atribuicao->viatura->matricula . ' - ' . $model->atribuicao->viatura->marca . ' ' . $model->atribuicao->viatura->modelo,
                ],
                [
                    'label' => 'Aprovado por',
                    'value' => $model->atribuicao->aprovadaPor->username,
                ],
                [
                    'label' => 'Data da aprovação',
                    'value' => $model->atribuicao->data_atribuicao,
                ],
                [
                    'label' => 'Quilómetros percorridos',
                    'value' => $model->kmPercorridos === null ? 'Ainda sem registo' : $model->kmPercorridos . ' km',
                ],
                [
                    'label' => 'Combustível abastecido',
                    'value' => $model->litros ? $model->litros . ' L / ' . $model->valorCombustivel . ' €' : 'Sem faturas',
                ],
            ],
        ]) ?>

    <?php endif; ?>

    <?php //trilha de auditoria: quem aprovou ou recusou, so para quem tem a permissao ?>
    <?php if (Yii::$app->user->can('verTrilhaAprovacoes') && $model->trilha): ?>

        <h4>Trilha de aprovações</h4>

        <table class="table table-striped table-bordered">
            <tr>
                <th>Data e hora</th>
                <th>Quem</th>
                <th>Ação</th>
                <th>Detalhe</th>
            </tr>
            <?php foreach ($model->trilha as $linha): ?>
                <tr>
                    <td><?= Html::encode($linha->data_hora) ?></td>
                    <td><?= Html::encode($linha->utilizador ? $linha->utilizador->username : 'Sistema') ?></td>
                    <td><?= Html::encode($linha->acao) ?></td>
                    <td><?= Html::encode($linha->detalhe) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

    <?php endif; ?>

</div>
