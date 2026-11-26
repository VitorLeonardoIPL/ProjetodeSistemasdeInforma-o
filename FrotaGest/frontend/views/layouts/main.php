<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var string $content */

use common\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\helpers\Html;

$this->render('_head');
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <?php $this->head() ?>
    <title><?= Html::encode($this->title ? $this->title . ' - ' . Yii::$app->name : Yii::$app->name) ?></title>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>
<!-- spinner enquanto a pagina carrega -->
<div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
    <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
        <span class="sr-only">A carregar...</span>
    </div>
</div>
<!-- fim do spinner -->

<?= $this->render('_header') ?>

<main id="main" role="main">

    <?php //a pagina inicial poe semBanner = true para nao ter banner ?>
    <?php if (empty($this->params['semBanner'])): ?>
        <!-- banner do topo com o titulo e os breadcrumbs -->
        <div class="container-fluid bg-breadcrumb mb-5">
            <div class="container text-center py-5" style="max-width: 900px;">
                <h4 class="text-white display-4 mb-4"><?= Html::encode($this->title) ?></h4>
                <?= Breadcrumbs::widget([
                    //primeiro link dos breadcrumbs
                        'homeLink' => ['label' => 'Início', 'url' => Yii::$app->homeUrl],
                    //o resto vem da view, se nao houver usa o titulo
                        'links' => $this->params['breadcrumbs'] ?? [$this->title],
                    //classes do template para centrar
                        'options' => ['class' => 'breadcrumb d-flex justify-content-center mb-0'],
                    //a pagina onde estou fica a vermelho
                        'activeItemTemplate' => "<li class=\"breadcrumb-item active text-primary\">{link}</li>\n",
                ]) ?>
            </div>
        </div>
        <!-- fim do banner -->
    <?php endif ?>

    <?php if (empty($this->params['semBanner'])): ?>
        <!-- paginas normais ficam dentro do container -->
        <div class="container">
            <!-- mensagens de sucesso e de erro -->
            <?= Alert::widget() ?>
            <?= $content ?>
        </div>
    <?php else: ?>
        <!-- a pagina inicial ocupa a largura toda -->
        <div class="container">
            <?= Alert::widget() ?>
        </div>
        <?= $content ?>
    <?php endif ?>
</main>

<?= $this->render('_footer') ?>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
