<?php

namespace backend\controllers;

use yii\web\Controller;
use yii\web\Response;
use Yii;

class SiteController extends Controller
{
    //pagina inicial, so para confirmar que o projeto esta a correr
    public function actionIndex()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        return ['api' => 'FrotaGest', 'estado' => 'a funcionar'];
    }
}
