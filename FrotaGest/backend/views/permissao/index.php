<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var yii\rbac\Role[] $roles */

$this->title = 'Permissões por role';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="permissao-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <table class="table table-bordered table-striped">
        <tr>
            <th>Role</th>
            <th>Ações</th>
        </tr>
        <!--uma linha por role-->
        <?php foreach ($roles as $role): ?>
            <tr>
                <td><?= Html::encode($role->name) ?></td>
                <td><?= Html::a('Editar permissões', ['update', 'role' => $role->name], ['class' => 'btn btn-sm btn-primary']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

</div>
