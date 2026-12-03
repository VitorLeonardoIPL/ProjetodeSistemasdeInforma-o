<?php

namespace backend\modules\api\controllers;

//ActiveController: controlador REST do Yii que ja traz o CRUD feito (index, view, create, update, delete)
use yii\rest\ActiveController;
//Response: tem as constantes dos formatos de resposta (JSON, XML, HTML...)
use yii\web\Response;

//controlador da API para as viaturas (responde em JSON para a app Android)
//rotas criadas pela UrlRule no main.php:
//  GET    /api/viaturas      -> lista todas as viaturas (index)
//  GET    /api/viaturas/1    -> mostra a viatura com id 1 (view)
//  POST   /api/viaturas      -> cria uma viatura nova (create)
//  PUT    /api/viaturas/1    -> altera a viatura com id 1 (update)
//  DELETE /api/viaturas/1    -> apaga a viatura com id 1 (delete)
class ViaturaController extends ActiveController
{
    //modelo que esta API usa (tabela viatura da base de dados)
    public $modelClass = 'common\models\viatura';

    //behaviors: filtros que correm antes de cada action
    public function behaviors()
    {
        //buscar os behaviors que o ActiveController ja traz
        $behaviors = parent::behaviors();

        //responder sempre em JSON (a app Android so usa JSON)
        //sem isto o browser recebia XML
        $behaviors['contentNegotiator']['formats'] = [
            'application/json' => Response::FORMAT_JSON,
        ];

        return $behaviors;
    }
}