<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use common\models\notificacao;
use hail812\adminlte\widgets\Menu;
use yii\helpers\Html;
use yii\helpers\Url;

//numero de notificacoes por ler para mostrar no menu
$porLer = notificacao::contarPorLer(Yii::$app->user->id);

?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="<?= Url::home() ?>" class="brand-link">
        <i class="brand-image fas fa-truck-moving" style="margin-top: 2px; opacity: .8"></i>
        <span class="brand-text font-weight-light"><?= Html::encode(Yii::$app->name) ?></span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="info">
                <a href="#" class="d-block"><?= Html::encode(Yii::$app->user->identity?->username) ?></a>
            </div>
        </div>

        <nav class="mt-2">
            <?= Menu::widget([
                'items' => [
                    ['label' => 'Dashboard', 'icon' => 'tachometer-alt', 'url' => ['/site/index'], 'visible' => Yii::$app->user->can('acederBackoffice')],
                    ['label' => 'Categorias', 'icon' => 'tags', 'url' => ['/categoria/index'], 'visible' => Yii::$app->user->can('verCategoria')],
                    ['label' => 'Viaturas', 'icon' => 'car', 'url' => ['/viatura/index'], 'visible' => Yii::$app->user->can('verViatura')],
                    //lista das requisicoes ja filtrada pelas pendentes
                    ['label' => 'Requisições pendentes', 'icon' => 'clipboard-list', 'url' => ['/requisicao/index', 'RequisicaoSearch[estado]' => 'pendente'], 'visible' => Yii::$app->user->can('verRequisicao')],
                    ['label' => 'Manutenções', 'icon' => 'wrench', 'url' => ['/manutencao/index'], 'visible' => Yii::$app->user->can('verHistoricoManutencoes')],
                    ['label' => 'Condutores', 'icon' => 'id-card', 'url' => ['/condutor/index'], 'visible' => Yii::$app->user->can('verCondutor')],
                    ['label' => 'Utilizadores', 'icon' => 'users', 'url' => ['/user/index'], 'visible' => Yii::$app->user->can('verUtilizador')],
                    ['label' => 'Permissões', 'icon' => 'shield-alt', 'url' => ['/permissao/index'], 'visible' => Yii::$app->user->can('gerirPermissoes')],
                    ['label' => 'Serviços externos', 'icon' => 'plug', 'url' => ['/servico-externo/index'], 'visible' => Yii::$app->user->can('gerirServicosExternos')],
                    ['label' => 'Parâmetros', 'icon' => 'sliders-h', 'url' => ['/parametro/index'], 'visible' => Yii::$app->user->can('configurarParametros')],
                    ['label' => $porLer ? "Notificações ($porLer)" : 'Notificações', 'icon' => 'bell', 'url' => ['/notificacao/index'], 'visible' => Yii::$app->user->can('verNotificacoes')],
                    ['label' => 'Logs', 'icon' => 'history', 'url' => ['/log/index'], 'visible' => Yii::$app->user->can('verLogs')],
                ],
            ]) ?>
        </nav>
    </div>
</aside>
