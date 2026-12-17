<?php

declare(strict_types=1);

namespace backend\tests\Functional;

use backend\tests\Support\FunctionalTester;
use common\fixtures\UserFixture;
use common\models\User;
use Yii;

final class LoginCest
{
    public function _fixtures(): array
    {
        return [
            'user' => [
                'class' => UserFixture::class,
                'dataFile' => codecept_data_dir() . 'login_data.php',
            ],
        ];
    }

    public function loginUser(FunctionalTester $I): void
    {
        //o erau precisa do role coordenador para entrar no back-office
        $utilizador = User::findByUsername('erau');
        $auth = Yii::$app->authManager;
        //tirar roles que tenham ficado de outros testes e dar so o de coordenador
        $auth->revokeAll($utilizador->id);
        $auth->assign($auth->getRole('coordenador'), $utilizador->id);

        $I->amOnRoute('/site/login');
        $I->submitForm('#login-form', [
            'LoginForm[username]' => 'erau',
            'LoginForm[password]' => 'password_0',
        ]);

        //o link de sair do layout do FrotaGest chama-se Terminar sessao
        $I->seeLink('Terminar sessão');
    }
}
