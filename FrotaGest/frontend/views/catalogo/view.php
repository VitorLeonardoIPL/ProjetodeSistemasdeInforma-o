<?php

/** @var yii\web\View $this */
/** @var common\models\viatura $model */
/** @var string $mes mes mostrado, formato AAAA-MM */
/** @var array $dias dia do mes => 'livre', 'reservado' ou 'manutencao' */

use common\models\viatura;
use yii\helpers\Html;

$this->title = $model->marca . ' ' . $model->modelo;
$this->params['breadcrumbs'][] = ['label' => 'Catálogo de viaturas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

//nomes dos meses em portugues (o date() escreve-os em ingles)
$nomesMeses = [1 => 'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];

$primeiro = strtotime($mes . '-01');
$tituloMes = $nomesMeses[(int) date('n', $primeiro)] . ' de ' . date('Y', $primeiro);
//dia da semana do dia 1: 1 = segunda ... 7 = domingo (para saber quantas celulas vazias ficam antes)
$diaSemanaPrimeiro = (int) date('N', $primeiro);

//texto e cor Bootstrap de cada estado de um dia
$estados = [
    'livre' => ['Livre', 'table-success'],
    'reservado' => ['Reservado', 'table-danger'],
    'manutencao' => ['Em manutenção', 'table-warning'],
];
?>
<div class="catalogo-view container py-5">

    <!-- o titulo ja aparece no banner do layout, por isso nao ha h1 aqui -->

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <?php if ($model->foto): ?>
                <!-- a foto fica em backend/web, por isso o endereco do backend vem do params.php -->
                <?= Html::img(Yii::$app->params['backendUrl'] . '/' . $model->foto, ['class' => 'img-fluid rounded', 'alt' => 'Foto da viatura']) ?>
            <?php else: ?>
                <?= Html::img('@web/img/sem-foto.svg', ['class' => 'img-fluid rounded', 'alt' => 'Sem foto']) ?>
            <?php endif ?>
        </div>
        <div class="col-md-8">
            <p class="mb-1">
                <span class="badge bg-secondary"><?= Html::encode($model->categoria->nome) ?></span>
                <span class="badge bg-light text-dark"><?= Html::encode($model->combustivel) ?></span>
            </p>
            <p class="mb-1 text-muted"><?= Html::encode($model->matricula) ?></p>
            <p class="mb-2">Estado: <?= Html::encode(viatura::estadoLabels()[$model->estado] ?? $model->estado) ?></p>
            <!-- nl2br(Html::encode()) mostra as quebras de linha sem deixar passar HTML -->
            <p><?= nl2br(Html::encode($model->caracteristicas)) ?></p>

            <?php if ($model->estado == viatura::ESTADO_MANUTENCAO): ?>
                <!-- a viatura em manutencao nao tem datas, por isso so ha este aviso -->
                <div class="alert alert-warning">Esta viatura está neste momento em manutenção.</div>
            <?php endif ?>
        </div>
    </div>

    <!-- navegacao entre meses: o mes vai no URL (?mes=AAAA-MM) -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <?= Html::a('« Mês anterior', ['view', 'id' => $model->id, 'mes' => date('Y-m', strtotime('-1 month', $primeiro))], ['class' => 'btn btn-outline-primary']) ?>
        <h4 class="mb-0"><?= Html::encode($tituloMes) ?></h4>
        <?= Html::a('Mês seguinte »', ['view', 'id' => $model->id, 'mes' => date('Y-m', strtotime('+1 month', $primeiro))], ['class' => 'btn btn-outline-primary']) ?>
    </div>

    <p class="text-muted">Carregue num dia livre para pedir uma viatura desta categoria a partir dessa data.</p>

    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>Seg</th><th>Ter</th><th>Qua</th><th>Qui</th><th>Sex</th><th>Sáb</th><th>Dom</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <?php
                //celulas vazias ate ao dia da semana do dia 1
                for ($i = 1; $i < $diaSemanaPrimeiro; $i++) {
                    echo '<td></td>';
                }

                //um dia por celula; a semana muda de linha ao domingo
                $coluna = $diaSemanaPrimeiro;
                foreach ($dias as $dia => $estado) {
                    [$texto, $classe] = $estados[$estado];
                    $conteudo = $dia . '<br><small>' . Html::encode($texto) . '</small>';

                    //data deste dia no formato AAAA-MM-DD
                    $data = $mes . '-' . str_pad((string) $dia, 2, '0', STR_PAD_LEFT);

                    //so os dias livres a partir de hoje levam ao pedido; reservados, em manutencao e passados ficam sem link
                    //o pedido e por categoria (o coordenador escolhe a viatura), por isso leva a categoria desta viatura
                    //a antecedencia minima e validada no passo 1 do pedido
                    if ($estado == 'livre' && $data >= date('Y-m-d')) {
                        $conteudo = Html::a($conteudo, ['/requisicao/create', 'passo' => 1, 'inicio' => $data, 'categoria' => $model->categoria_id], [
                            'class' => 'd-block text-decoration-none',
                            'title' => 'Pedir uma viatura a partir deste dia',
                        ]);
                    }

                    echo '<td class="' . $classe . '">' . $conteudo . '</td>';

                    if ($coluna == 7 && $dia < count($dias)) {
                        echo '</tr><tr>';
                        $coluna = 0;
                    }
                    $coluna++;
                }

                //celulas vazias ate ao fim da ultima semana
                for ($i = $coluna; $i <= 7 && $coluna > 1; $i++) {
                    echo '<td></td>';
                }
                ?>
            </tr>
        </tbody>
    </table>

    <!-- legenda -->
    <p>
        <span class="badge bg-success">Livre</span>
        <span class="badge bg-danger">Reservado</span>
        <span class="badge bg-warning text-dark">Em manutenção</span>
    </p>

    <?= Html::a('« Voltar ao catálogo', ['index'], ['class' => 'btn btn-outline-secondary']) ?>

</div>
