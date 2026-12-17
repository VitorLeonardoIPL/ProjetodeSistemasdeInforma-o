<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var array $ocupacao */
/** @var array $departamentos */
/** @var array $paradas */
/** @var int $diasParada */

use common\models\condutor;
use common\models\manutencao;
use common\models\requisicao;
use common\models\viatura;
use hail812\adminlte\widgets\SmallBox;
use yii\helpers\Html;

$this->title = 'Dashboard';
$this->params['breadcrumbs'] = [['label' => $this->title]];
?>
<div class="row">
<?php if (Yii::$app->user->can('verViatura')): ?>
    <div class="col-lg-3 col-6">
        <?= SmallBox::widget([
            'title' => (string) viatura::find()->count(),
            'text' => 'Viaturas',
            'icon' => 'fas fa-car',
        ]) ?>
    </div>
<?php endif; ?>
<?php if (Yii::$app->user->can('verViatura')): ?>
    <div class="col-lg-3 col-6">
        <?= SmallBox::widget([
            'title' => (string) viatura::find()->where(['estado' => 'disponivel'])->count(),
            'text' => 'Viaturas disponíveis',
            'icon' => 'fas fa-check',
            'theme' => 'success',
        ]) ?>
    </div>
<?php endif; ?>
<?php if (Yii::$app->user->can('verRequisicao')): ?>
    <div class="col-lg-3 col-6">
        <?= SmallBox::widget([
            'title' => (string) requisicao::find()->where(['estado' => 'pendente'])->count(),
            'text' => 'Requisições pendentes',
            'icon' => 'fas fa-clipboard-list',
            'theme' => 'warning',
        ]) ?>
    </div>
<?php endif; ?>
<?php if (Yii::$app->user->can('verCondutor')): ?>
    <div class="col-lg-3 col-6">
        <?= SmallBox::widget([
            'title' => (string) condutor::find()->count(),
            'text' => 'Condutores',
            'icon' => 'fas fa-id-card',
            'theme' => 'info',
        ]) ?>
    </div>
<?php endif; ?>

</div>

<?php //dashboard de ocupacao, so para quem tem a permissao verDashboard ?>
<?php if (Yii::$app->user->can('verDashboard')): ?>
<div class="row">
    <div class="col-md-6">
        <h4>Taxa de ocupação por viatura (últimos 30 dias)</h4>
        <table class="table table-bordered">
            <tr>
                <th>Viatura</th>
                <th style="width: 60%">Ocupação</th>
            </tr>
            <?php foreach ($ocupacao as $linha): ?>
                <tr>
                    <td><?= Html::encode($linha['matricula']) ?></td>
                    <td>
                        <div class="progress">
                            <div class="progress-bar bg-primary" style="width: <?= (int) $linha['taxa'] ?>%"></div>
                        </div>
                        <?= (int) $linha['taxa'] ?> %
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="col-md-6">
        <h4>Ocupação por departamento (últimos 30 dias)</h4>
        <table class="table table-bordered">
            <tr>
                <th>Departamento</th>
                <th>Pedidos</th>
                <th>Dias reservados</th>
            </tr>
            <?php foreach ($departamentos as $nome => $dados): ?>
                <tr>
                    <td><?= Html::encode($nome) ?></td>
                    <td><?= (int) $dados['pedidos'] ?></td>
                    <td><?= (int) $dados['dias'] ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$departamentos): ?>
                <tr><td colspan="3">Sem pedidos aprovados nos últimos 30 dias.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <h4>Viaturas paradas há mais de <?= (int) $diasParada ?> dias</h4>
        <table class="table table-bordered">
            <tr>
                <th>Viatura</th>
                <th>Última utilização</th>
                <th>Dias parada</th>
            </tr>
            <?php foreach ($paradas as $linha): ?>
                <tr>
                    <td><?= Html::encode($linha['matricula']) ?></td>
                    <td><?= $linha['ultima'] === null ? 'nunca usada' : Html::encode($linha['ultima']) ?></td>
                    <td><?= $linha['dias'] === null ? '-' : (int) $linha['dias'] ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$paradas): ?>
                <tr><td colspan="3">Nenhuma viatura parada.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</div>
<?php endif; ?>
