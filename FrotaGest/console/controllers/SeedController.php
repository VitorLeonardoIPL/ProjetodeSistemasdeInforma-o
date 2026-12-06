<?php

namespace console\controllers;

use common\models\categoria;
use common\models\perfil;
use common\models\requisicao;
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
        //o role usa as constantes do model User
        $utilizadores = [
            'Admin' => ['admin@ulo.pt', User::ROLE_ADMINISTRADOR],
            'coordenador' => ['coordenador@ulo.pt', User::ROLE_COORDENADOR],
            'tecnico' => ['tecnico@ulo.pt', User::ROLE_TECNICO],
            'colaborador' => ['colaborador@ulo.pt', User::ROLE_COLABORADOR],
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

    // php yii seed/requisicoes (criar primeiro as categorias no back-office)
    public function actionRequisicoes()
    {
        //os pedidos ficam na conta do colaborador de teste
        $user = User::findOne(['username' => 'colaborador']);
        if (!$user) {
            echo "Falta o user colaborador. Corre primeiro: php yii seed/init\n";
            return;
        }

        //as categorias sao criadas a mao, aqui so se usa a primeira
        $categoria = categoria::find()->orderBy('id')->one();
        if (!$categoria) {
            echo "Nao ha categorias. Cria uma no back-office primeiro.\n";
            return;
        }

        //se ja tem pedidos nao criar outra vez
        if (requisicao::find()->where(['utilizador_id' => $user->id])->count() > 0) {
            echo "O colaborador ja tem pedidos, nao foi criado nenhum.\n";
            return;
        }

        //destino => [dias ate comecar, dias ate acabar, motivo]
        $pedidos = [
            'Porto' => [7, 8, 'Visita a um cliente'],
            'Coimbra' => [14, 16, 'Formacao'],
        ];

        foreach ($pedidos as $destino => $dados) {
            $pedido = new requisicao();
            $pedido->utilizador_id = $user->id;
            $pedido->categoria_id = $categoria->id;
            $pedido->data_inicio = date('Y-m-d', strtotime("+{$dados[0]} days"));
            $pedido->data_fim = date('Y-m-d', strtotime("+{$dados[1]} days"));
            $pedido->destino = $destino;
            $pedido->motivo = $dados[2];
            $pedido->estado = requisicao::ESTADO_PENDENTE;
            $pedido->data_pedido = date('Y-m-d H:i:s');

            if ($pedido->save()) {
                echo "Pedido para $destino criado na categoria {$categoria->nome}\n";
            } else {
                echo "Erro no pedido para $destino\n";
            }
        }
    }
}
