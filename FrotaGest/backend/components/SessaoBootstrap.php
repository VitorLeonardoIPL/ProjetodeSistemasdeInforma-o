<?php

namespace backend\components;

use common\models\parametro;
use yii\base\BootstrapInterface;

/**
 * Dar ao authTimeout do Yii o tempo de expiracao da sessao que esta nos Parametros (BO-49)
 */
//corre logo no arranque da aplicacao, antes de o Yii ir ver se o utilizador ja tem sessao
//o authTimeout termina a sessao depois destes segundos sem atividade
class SessaoBootstrap implements BootstrapInterface
{
    public function bootstrap($app)
    {
        $minutos = (int) parametro::valor('sessao_expiracao_min', 30);

        $app->user->authTimeout = $minutos * 60;
    }
}
