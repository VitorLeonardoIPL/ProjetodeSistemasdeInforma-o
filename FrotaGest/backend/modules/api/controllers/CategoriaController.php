<?php

namespace backend\modules\api\controllers;

use backend\modules\api\components\ApiController;

//controlador da API para as categorias das viaturas
//rota no main.php (com ?access-token=TOKEN):
//  GET /api/categorias  -> lista as categorias, a app precisa do nome e do id
class CategoriaController extends ApiController
{
    public $modelClass = 'common\models\categoria';

    //a app so le as categorias, criar e alterar é no backoffice
    public function actions()
    {
        $actions = parent::actions();

        unset($actions['view'], $actions['create'], $actions['update'], $actions['delete']);

        return $actions;
    }
}
