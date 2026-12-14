<?php

namespace backend\modules\api\components;

use Yii;
use yii\filters\auth\QueryParamAuth;
use yii\rest\ActiveController;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Classe base dos controladores da API
 * Tem o que e igual em todos: resposta em JSON e autenticacao por token
 * Os controladores (Viatura, Requisicao, Fatura, Notificacao) estendem esta classe em vez do ActiveController
 */
class ApiController extends ActiveController
{
    //behaviors: filtros que correm antes de cada action
    public function behaviors()
    {
        //buscar os behaviors que o ActiveController ja traz
        $behaviors = parent::behaviors();

        //responder sempre em JSON (a app Android so usa JSON), sem isto o browser recebia XML
        $behaviors['contentNegotiator']['formats'] = [
            'application/json' => Response::FORMAT_JSON,
        ];

        //autenticacao por token no URL: ...?access-token=TOKEN (Ficha 5)
        //o Yii chama o User::findIdentityByAccessToken($token); sem token ou com token errado da 401
        $behaviors['authenticator'] = [
            'class' => QueryParamAuth::className(),
        ];

        return $behaviors;
    }

    //corre antes de cada action, ja com o user autenticado
    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        //so entra na API quem tem a permissao do RBAC 'acederApp' (o tecnico nao tem)
        if (!Yii::$app->user->can('acederApp')) {
            throw new ForbiddenHttpException('Sem permissão para usar a app.');
        }

        return true;
    }

    //verificar uma permissao do RBAC, se o user nao a tiver da erro 403
    //$params serve para as regras, por exemplo ['requisicao' => $model] na regra do dono
    protected function exigir($permissao, $params = [])
    {
        if (!Yii::$app->user->can($permissao, $params)) {
            throw new ForbiddenHttpException('Sem permissão para esta operação.');
        }
    }

    //ir buscar um registo pelo id para as actions personalizadas, se nao existir da 404
    protected function encontrar($id)
    {
        $modelClass = $this->modelClass;
        $model = $modelClass::findOne($id);

        if ($model === null) {
            throw new NotFoundHttpException('Registo não encontrado.');
        }

        return $model;
    }
}
