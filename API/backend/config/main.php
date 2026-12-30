<?php

$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php'
);

return [
    'id' => 'app-backend',
    'name' => 'FrotaGest API',
    'language' => 'pt',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'backend\controllers',
    'bootstrap' => ['log'],
    'modules' => [
        'api' => [
            'class' => 'backend\modules\api\ModuleAPI',
        ],
    ],
    'components' => [
        'request' => [
            'parsers' => [
                'application/json' => 'yii\web\JsonParser',
            ],
        ],
        'user' => [
            'identityClass' => \common\models\User::class,
            'enableSession' => false,
        ],
        'log' => [
            'targets' => [
                [
                    'class' => \yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            //URLs sem index.php, precisa do ficheiro web/.htaccess (Ficha 4)
            'showScriptName' => false,
            'rules' => [
                //API REST (UC de SIS) - cada UrlRule cria o GET, POST, PUT e DELETE do controlador
                //login da app: devolve o token
                'POST api/auth/login' => 'api/auth/login',
                //viaturas: /api/viaturas (o Yii poe o plural sozinho)
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'api/viatura',
                    'extraPatterns' => [
                        'GET {id}/disponibilidade' => 'disponibilidade', //actionDisponibilidade
                    ],
                ],
                //requisicoes: o plural em portugues e dado a mao (o Yii fazia 'requisicaos')
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => ['api/requisicoes' => 'api/requisicao'],
                    'extraPatterns' => [
                        'GET {id}/detalhe' => 'detalhe',       //actionDetalhe
                        'GET {id}/faturas' => 'faturas',       //actionFaturas (master/detail)
                        'GET {id}/checklists' => 'checklists', //actionChecklists (master/detail)
                        'POST {id}/checklists' => 'gravar-checklist', //actionGravarChecklist
                    ],
                ],
                //faturas de combustivel: /api/faturas
                ['class' => 'yii\rest\UrlRule', 'controller' => 'api/fatura'],
                //categorias das viaturas: /api/categorias
                ['class' => 'yii\rest\UrlRule', 'controller' => 'api/categoria'],
                //viaturas favoritas: /api/favoritos
                ['class' => 'yii\rest\UrlRule', 'controller' => 'api/favorito'],
                //notificacoes: plural dado a mao
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => ['api/notificacoes' => 'api/notificacao'],
                    'extraPatterns' => [
                        'GET porler' => 'porler', //actionPorler
                        'PUT lidas' => 'lidas',   //actionLidas
                    ],
                ],
            ],
        ],

    ],
    'params' => $params,
];
