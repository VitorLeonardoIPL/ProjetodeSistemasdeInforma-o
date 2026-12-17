<?php

use common\models\checklist;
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
            [
                'attribute' => 'link_trajeto',
                'format' => 'raw',
                //so vira link se for do Google Maps (nos pedidos antigos pode ser texto livre)
                'value' => $model->link_trajeto
                    ? (preg_match('#^https://(maps\.app\.goo\.gl|maps\.google\.com|www\.google\.com/maps|google\.com/maps|goo\.gl/maps)#i', $model->link_trajeto)
                        ? Html::a('Abrir no Google Maps', $model->link_trajeto, ['target' => '_blank', 'rel' => 'noopener'])
                        : Html::encode($model->link_trajeto))
                    : null,
            ],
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

        <?php //fotografias do check-in (rececao) e do check-out (entrega) lado a lado, para ver os danos ?>
        <?php $rececao = $model->checklistDoTipo(checklist::TIPO_RECECAO); ?>
        <?php $entrega = $model->checklistDoTipo(checklist::TIPO_ENTREGA); ?>

        <h4>Fotografias da viatura</h4>

        <?php if (!$rececao && !$entrega): ?>
            <p>Ainda sem fotografias: a app regista-as no check-in e no check-out.</p>
        <?php else: ?>
            <div class="row">
                <div class="col-md-6"><b>Check-in (receção)</b></div>
                <div class="col-md-6"><b>Check-out (entrega)</b></div>
            </div>
            <?php foreach (checklist::posicaoLabels() as $posicao => $nome): ?>
                <div class="row mb-3">
                    <?php foreach ([$rececao, $entrega] as $checklist): ?>
                        <div class="col-md-6">
                            <?= Html::encode($nome) ?>:
                            <?php $foto = $checklist ? $checklist->fotoDaPosicao($posicao) : null; ?>
                            <?php if ($foto): ?>
                                <br><?= Html::a(Html::img('@web/' . $foto->ficheiro, ['class' => 'img-fluid', 'style' => 'max-height:200px', 'alt' => $nome]), '@web/' . $foto->ficheiro, ['target' => '_blank']) ?>
                            <?php else: ?>
                                <span class="text-muted">sem fotografia</span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php //faturas de combustivel desta viagem, so para quem tem a permissao ?>
        <?php if (Yii::$app->user->can('verFaturas')): ?>

            <h4>Faturas de combustível</h4>

            <?php if (!$model->atribuicao->faturaCombustivels): ?>
                <p>Sem faturas.</p>
            <?php else: ?>
                <table class="table table-striped table-bordered">
                    <tr>
                        <th>Data</th>
                        <th>Litros</th>
                        <th>Valor</th>
                        <th>Fatura</th>
                    </tr>
                    <?php foreach ($model->atribuicao->faturaCombustivels as $fatura): ?>
                        <tr>
                            <td><?= Html::encode($fatura->data_registo) ?></td>
                            <td><?= Html::encode($fatura->litros) ?></td>
                            <td><?= Html::encode($fatura->valor) ?> €</td>
                            <td><?= Html::a('Abrir', '@web/' . $fatura->fotografia, ['target' => '_blank']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>

        <?php endif; ?>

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
