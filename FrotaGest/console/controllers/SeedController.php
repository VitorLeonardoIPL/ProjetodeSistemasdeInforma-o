<?php

namespace console\controllers;

use common\models\perfil;
use common\models\User;
use Yii;
use yii\console\Controller;

/**
 * Cria os users de teste e da o role a cada um (so para desenvolvimento)
 */
class SeedController extends Controller
{
    // php yii seed/init (correr depois do migrate e do rbac/init)
    public function actionInit()
    {
        //authManager para atribuir os roles
        $auth = Yii::$app->authManager;

        //users de teste: username => [email, role]
        $utilizadores = [
            'Admin' => ['admin@ulo.pt', 'administrador'],
            'coordenador' => ['coordenador@ulo.pt', 'coordenador'],
            'tecnico' => ['tecnico@ulo.pt', 'tecnico'],
            'colaborador' => ['colaborador@ulo.pt', 'colaborador'],
        ];

        //antes ve se os roles ja existem na BD
        foreach ($utilizadores as $dados) {
            if (!$auth->getRole($dados[1])) {
                echo "O role {$dados[1]} nao existe. Corre primeiro: php yii rbac/init\n";
                return;
            }
        }

        foreach ($utilizadores as $username => $dados) {
            //transacao: se der erro neste user nao fica nada a meio
            $transacao = Yii::$app->db->beginTransaction();
            try {
                //se o user ja existe nao cria outro nem muda a password
                $user = User::findOne(['username' => $username]);
                $estado = 'ja existia';
                if (!$user) {
                    $user = new User();
                    $user->username = $username;
                    $user->email = $dados[0];
                    $user->setPassword('12345678');
                    $user->generateAuthKey();
                    $user->status = User::STATUS_ACTIVE;
                    $user->save(false);
                    $estado = 'criado';
                }

                //cria o perfil se ainda nao tiver, o nome fica igual ao username
                $perfil = perfil::findOne(['user_id' => $user->id]);
                if (!$perfil) {
                    $perfil = new perfil(['user_id' => $user->id, 'nome' => $username]);
                    $perfil->save();
                }

                //cada user fica so com um role
                $auth->revokeAll($user->id);
                $auth->assign($auth->getRole($dados[1]), $user->id);

                $transacao->commit();
                echo "$username ($estado): role {$dados[1]}\n";
            } catch (\Throwable $e) {
                $transacao->rollBack();
                echo "$username: erro ({$e->getMessage()})\n";
            }
        }

        echo "Utilizadores de teste prontos. Password de todos: 12345678\n";
    }
}
