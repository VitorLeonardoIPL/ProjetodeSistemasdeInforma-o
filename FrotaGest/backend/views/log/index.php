<?php

use common\models\log_auditoria;
use common\models\User;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var backend\models\LogSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Logs';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="log-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            //no filtro da data ha dois campos: de (inicio) e ate (fim)
            [
                'attribute' => 'data_hora',
                'filter' => Html::activeInput('date', $searchModel, 'data_de') . Html::activeInput('date', $searchModel, 'data_ate'),
            ],
            //mostrar o username, os registos da consola nao tem user
            [
                'attribute' => 'utilizador_id',
                'value' => function ($model) {
                    return $model->utilizador ? $model->utilizador->username : 'Sistema';
                },
                'filter' => ArrayHelper::map(User::find()->orderBy('username')->all(), 'id', 'username'),
            ],
            [
                'attribute' => 'canal',
                'value' => function ($model) {
                    return log_auditoria::canalLabels()[$model->canal] ?? $model->canal;
                },
                'filter' => log_auditoria::canalLabels(),
            ],
            'acao',
            [
                'attribute' => 'nivel',
                'value' => function ($model) {
                    return log_auditoria::nivelLabels()[$model->nivel] ?? $model->nivel;
                },
                'filter' => log_auditoria::nivelLabels(),
            ],
            [
                'class' => ActionColumn::className(),
                //so da para ver o detalhe
                'template' => '{view}',
            ],
        ],
    ]); ?>

</div>
