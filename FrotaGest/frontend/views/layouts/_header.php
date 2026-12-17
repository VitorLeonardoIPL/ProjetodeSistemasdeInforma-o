<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\bootstrap5\Nav;
use yii\helpers\Html;

//links do menu
//o Nav faz um link por cada item e marca a pagina onde estou
$items = [
        ['label' => 'Início','url' => ['/site/index'],
        ],
        //so aparece a quem tem a permissao verCatalogo no RBAC (sem login nao aparece)
        ['label' => 'Catálogo','url' => ['/catalogo/index'],
            'visible' => Yii::$app->user->can('verCatalogo'),
        ],
        //so aparece a quem tem a permissao criarRequisicao no RBAC
        ['label' => 'Novo pedido','url' => ['/requisicao/create'],
            'visible' => Yii::$app->user->can('criarRequisicao'),
        ],
        ['label' => 'Sobre','url' => ['/site/about'],
        ],
        ['label' => 'Contacto','url' => ['/site/contact'],
        ],
];

?>
<!-- menu do topo (do template Cental) -->
<div class="container-fluid nav-bar sticky-top px-0 px-lg-4 py-2 py-lg-0">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light">

            <!-- logotipo e nome, carregar volta a pagina inicial -->
            <a href="<?= Yii::$app->homeUrl ?>" class="navbar-brand p-0">
                <h1 class="display-6 text-primary"><i class="fas fa-car-alt me-3"></i><?= Html::encode(Yii::$app->name) ?></h1>
            </a>

            <!-- botao do menu no telemovel -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarCollapse">

                <!-- links no meio -->
                <?= Nav::widget(['options' => ['class' => 'navbar-nav mx-auto py-0'],'items' => $items,
                ]) ?>

                <!-- botoes da direita, mudam se tiver login ou nao -->
                <?php if (Yii::$app->user->isGuest): ?>
                    <?= Html::a('Registar', ['/site/signup'], ['class' => 'btn btn-outline-primary rounded-pill py-2 px-4 me-2']) ?>
                    <?= Html::a('Entrar', ['/site/login'], ['class' => 'btn btn-primary rounded-pill py-2 px-4']) ?>
                <?php else: ?>
                    <!-- nome do user com login -->
                    <span class="me-3"><i class="fas fa-user text-primary me-2"></i><?= Html::encode(Yii::$app->user->identity->username) ?></span>
                    <!-- o logout tem de ser POST, por isso e um form -->
                    <?= Html::beginForm(['/site/logout'], 'post', ['class' => 'd-inline']) ?>
                    <?= Html::submitButton('Sair', ['class' => 'btn btn-primary rounded-pill py-2 px-4']) ?>
                    <?= Html::endForm() ?>
                <?php endif ?>

            </div>
        </nav>
    </div>
</div>
<!-- fim do menu -->