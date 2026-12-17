<?php

//Teste funcional do back-office (ficha 7): entrar, criar uma viatura pelo formulario e ver na base de dados
namespace backend\tests\Functional;

use backend\tests\Support\FunctionalTester;
use common\fixtures\UserFixture;
use common\models\categoria;
use common\models\User;
use Yii;

class ViaturaCest
{
    //carrega o utilizador de teste (erau, password_0) antes de cada teste
    public function _fixtures()
    {
        return [
            'user' => [
                'class' => UserFixture::class,
                'dataFile' => codecept_data_dir() . 'login_data.php',
            ],
        ];
    }

    //o formulario grava mesmo na base de dados, por isso apaga-se o que o teste criou
    public function _after(FunctionalTester $I)
    {
        \common\models\viatura::deleteAll(['matricula' => '00-TE-99']);
        categoria::deleteAll(['nome' => 'Categoria de teste']);
        Yii::$app->authManager->revokeAll(User::findByUsername('erau')->id);
    }

    public function criarViatura(FunctionalTester $I)
    {
        //o erau precisa do role coordenador para entrar no back-office e criar viaturas
        $utilizador = User::findByUsername('erau');
        $auth = Yii::$app->authManager;
        //tirar roles que tenham ficado de outros testes e dar so o de coordenador
        $auth->revokeAll($utilizador->id);
        $auth->assign($auth->getRole('coordenador'), $utilizador->id);

        //uma categoria para escolher no formulario
        $categoria = new categoria();
        $categoria->nome = 'Categoria de teste';
        $categoria->save();

        //entrar no back-office
        $I->amOnRoute('/site/login');
        $I->submitForm('#login-form', [
            'LoginForm[username]' => 'erau',
            'LoginForm[password]' => 'password_0',
        ]);
        //o link de sair do layout do FrotaGest chama-se Terminar sessao
        $I->seeLink('Terminar sessão');

        //abrir o formulario de criar viatura e submeter
        $I->amOnRoute('/viatura/create');
        $I->submitForm('.viatura-form form', [
            'viatura[categoria_id]' => $categoria->id,
            'viatura[matricula]' => '00-TE-99',
            'viatura[marca]' => 'Peugeot',
            'viatura[modelo]' => '208',
            'viatura[combustivel]' => 'Diesel',
            'viatura[estado]' => 'disponivel',
            'viatura[km_atual]' => 10,
        ]);

        //a viatura ficou gravada na base de dados
        $I->seeRecord('common\models\viatura', [
            'matricula' => '00-TE-99',
            'marca' => 'Peugeot',
        ]);
    }
}
