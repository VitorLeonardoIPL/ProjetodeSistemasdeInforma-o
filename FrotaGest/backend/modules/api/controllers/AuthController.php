<?php

namespace backend\modules\api\controllers;

use common\models\condutor;
use common\models\log_auditoria;
use common\models\User;
use Yii;
use yii\filters\auth\HttpBasicAuth;
use yii\rest\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\Response;

/**
 * Login da app: recebe email (ou username) e password e devolve o token
 * Rota: POST /api/auth/login
 * Usa HttpBasicAuth da Ficha 5: a app envia o cabecalho Authorization: Basic base64(email:password)
 */
class AuthController extends Controller
{
    //behaviors: filtros que correm antes de cada action
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        //responder sempre em JSON
        $behaviors['contentNegotiator']['formats'] = [
            'application/json' => Response::FORMAT_JSON,
        ];

        //o login usa user e password; em vez do findIdentityByAccessToken o Yii chama o nosso metodo auth()
        $behaviors['authenticator'] = [
            'class' => HttpBasicAuth::className(),
            'auth' => [$this, 'auth'],
        ];

        return $behaviors;
    }

    //verbos aceites em cada action (outro verbo da erro 405)
    protected function verbs()
    {
        return [
            'login' => ['POST'],
        ];
    }

    //chamado pelo HttpBasicAuth em cada pedido com o user e a password que vieram no cabecalho
    public function auth($username, $password)
    {
        //a app faz login com o email, mas tambem aceitamos o username
        $user = User::findOne(['email' => $username, 'status' => User::STATUS_ACTIVE])
            ?? User::findByUsername($username);

        if ($user && $user->validatePassword($password)) {
            return $user;
        }

        //credenciais erradas
        throw new ForbiddenHttpException('Email ou password errados.');
    }

    //POST /api/auth/login -> devolve o token e os dados basicos do user
    public function actionLogin()
    {
        //aqui o HttpBasicAuth ja validou o user e a password
        $user = Yii::$app->user->identity;

        //o tecnico (e quem nao tem role) nao usa a app
        if (!Yii::$app->user->can('acederApp')) {
            throw new ForbiddenHttpException('Este utilizador não pode usar a app.');
        }

        //fica no log que este user entrou na app
        log_auditoria::registar('Iniciou sessão na app', 'user', $user->id, $user->username);

        //o nome vem do condutor ligado a esta conta (criado no backoffice, em Condutores)
        $condutor = condutor::findOne(['utilizador_id' => $user->id, 'ativo' => condutor::ATIVO]);
        //se a conta nao tiver condutor fica o nome do perfil e, em ultimo caso, o username
        $nome = $condutor ? $condutor->nome : ($user->perfil ? $user->perfil->nome : $user->username);

        //nunca devolver o $user inteiro: tinha o password_hash
        return [
            'id' => $user->id,
            'username' => $user->username,
            'email' => $user->email,
            'nome' => $nome,
            'role' => $user->getRole(),
            //token para enviar nos outros pedidos: ...?access-token=TOKEN
            'token' => $user->auth_key,
        ];
    }
}
