<?php

$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-backend',
    'name' => 'FrotaGest',
    //portugues de Portugal: traduz as mensagens do Yii (paginacao, validacoes, botoes da tabela)
    'language' => 'pt',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'backend\controllers',
    //a SessaoBootstrap poe no authTimeout o tempo de expiracao da sessao que esta nos Parametros
    'bootstrap' => ['log', \backend\components\SessaoBootstrap::class],
    'modules' => [
        'api' => [
            'class' => 'backend\modules\api\ModuleAPI',
        ],
    ],
    'components' => [
        'request' => [
            'csrfParam' => '_csrf-backend',
            'parsers' => [
                'application/json' => 'yii\web\JsonParser',
            ],
        ],
        'user' => [
            'identityClass' => \common\models\User::class,
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-backend', 'httpOnly' => true],
        ],
        'session' => [
            // this is the name of the session cookie used for login on the backend
            'name' => 'advanced-backend',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => \yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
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
