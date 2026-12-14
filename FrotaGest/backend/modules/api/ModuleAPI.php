<?php

namespace backend\modules\api;

/**
 * Modulo da API REST (UC de SIS) - e aqui que a app Android vai buscar e enviar os dados
 */
class ModuleAPI extends \yii\base\Module
{
    //pasta onde o modulo procura os controladores (api/viatura -> controllers\ViaturaController)
    public $controllerNamespace = 'backend\modules\api\controllers';

    public function init()
    {
        parent::init();

        //a API nao guarda sessao nem cookies (stateless): cada pedido tem de trazer o token (Ficha 5, passo 1)
        //so corre nos pedidos /api/..., o backoffice continua com sessao
        \Yii::$app->user->enableSession = false;
    }
}
