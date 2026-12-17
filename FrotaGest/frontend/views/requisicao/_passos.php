<?php

/** @var yii\web\View $this */
/** @var int $atual numero do passo onde estamos (1 a 4) */

//nome de cada passo, na ordem
$passos = [1 => 'Datas', 2 => 'Categoria', 3 => 'Destino e motivo', 4 => 'Confirmação'];
?>
<!-- indicador dos 4 passos: o atual fica a azul e os anteriores a verde -->
<ol class="list-unstyled d-flex flex-wrap gap-2 mb-4">
    <?php foreach ($passos as $numero => $nome): ?>
        <?php $classe = $numero == $atual ? 'bg-primary' : ($numero < $atual ? 'bg-success' : 'bg-secondary') ?>
        <li><span class="badge <?= $classe ?> p-2"><?= $numero ?>. <?= $nome ?></span></li>
    <?php endforeach ?>
</ol>
