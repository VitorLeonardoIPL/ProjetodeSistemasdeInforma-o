<?php

namespace backend\modules\api\controllers;

use Yii;
use backend\modules\api\components\ApiController;
use common\models\favorito;
use yii\data\ActiveDataProvider;

//controlador da API para as viaturas favoritas (estrela da app)
//rotas no main.php (todas com ?access-token=TOKEN):
//  GET    /api/favoritos    -> lista os favoritos do user (index)
//  POST   /api/favoritos    -> {"viatura_id":1} marca a viatura (create)
//  DELETE /api/favoritos/1  -> desmarca a viatura 1, o numero é o id da VIATURA (delete)
//a app pode repetir o POST e o DELETE (quando volta a rede) que o resultado é o mesmo
class FavoritoController extends ApiController
{
    public $modelClass = 'common\models\favorito';

    public function actions()
    {
        $actions = parent::actions();

        //a lista so tem os favoritos do user
        $actions['index']['prepareDataProvider'] = [$this, 'listaFavoritos'];

        //create e delete sao nossos, view e update nao fazem falta
        unset($actions['view'], $actions['create'], $actions['update'], $actions['delete']);

        return $actions;
    }

    public function listaFavoritos()
    {
        return new ActiveDataProvider([
            'query' => favorito::find()->where(['utilizador_id' => Yii::$app->user->id]),
        ]);
    }

    public function actionCreate()
    {
        $dados = Yii::$app->request->getBodyParams();
        //o user é sempre o do token, a app so manda a viatura
        $favorito = ['utilizador_id' => Yii::$app->user->id, 'viatura_id' => $dados['viatura_id'] ?? null];

        //se ja for favorita devolve a que existe
        $model = favorito::findOne($favorito);
        if ($model !== null) {
            return $model;
        }

        $model = new favorito($favorito);
        if ($model->save()) {
            Yii::$app->response->statusCode = 201;
        }

        //se houver erros o Yii devolve 422
        return $model;
    }

    public function actionDelete($id)
    {
        //so apaga o favorito do proprio user
        favorito::deleteAll(['utilizador_id' => Yii::$app->user->id, 'viatura_id' => $id]);

        Yii::$app->response->statusCode = 204;
    }
}
