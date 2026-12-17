<?php

namespace console\controllers;

use common\models\categoria;
use common\models\perfil;
use common\models\requisicao;
use common\models\User;
use common\models\viatura;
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

    // php yii seed/viaturas (as 5 viaturas da frota, ligadas aos calendarios Google que ja existem)
    // os dados (marca, modelo, combustivel, categoria) sao de teste, a matricula e o calendario sao os reais
    public function actionViaturas()
    {
        //matricula => [marca, modelo, combustivel, categoria, caracteristicas, id do calendario Google]
        $viaturas = [
            '07-SO-68' => ['Renault', 'Clio', 'Gasolina', 'Ligeiro', '5 lugares, ar condicionado', '2d3d36d55c63fbb4f22f4796a59a4a61b486cc8b95c8d3e6089eaf657e38633c@group.calendar.google.com'],
            '10-GV-74' => ['Peugeot', '208', 'Diesel', 'Ligeiro', '5 lugares, ar condicionado', '73cfe21160d67242cf24342f39f1f60df1602fd2f70739b7354327e1e7b0153d@group.calendar.google.com'],
            '19-30-VV' => ['Toyota', 'Yaris', 'Híbrido', 'Ligeiro', '5 lugares, ar condicionado', '52006c96a0ce71e3b0ccbd426ea7af4e72ab41fea229241b8182420994b150c9@group.calendar.google.com'],
            '78-DE-68' => ['Renault', 'Master', 'Diesel', 'Mercadorias', 'Carrinha de carga, 3 lugares', 'd1b06e719b7a17e0f70dffe7ff97cbfe3b55d1b64924d43cf8385c00b0ecfd8e@group.calendar.google.com'],
            '80-DE-87' => ['Ford', 'Transit', 'Diesel', 'Mercadorias', 'Carrinha de carga, 3 lugares', '453e0f7c3ebb8c84f80f295d50e4b770ed7f8f063300cdbf14e0701cbb065bd8@group.calendar.google.com'],
        ];

        foreach ($viaturas as $matricula => $dados) {
            //se a viatura ja existe nao cria outra nem muda o que la esta
            $existente = viatura::findOne(['matricula' => $matricula]);
            if ($existente) {
                //so se nao tiver foto e que fica com a de demonstracao
                if (!$existente->foto && is_file(Yii::getAlias('@backend/web/img/viaturas/') . $matricula . '.jpg')) {
                    $existente->foto = 'img/viaturas/' . $matricula . '.jpg';
                    $existente->save(false);
                    echo "$matricula: ja existia, ficou com a foto de demonstracao\n";
                } else {
                    echo "$matricula: ja existia\n";
                }
                continue;
            }

            //a categoria e criada se ainda nao existir (Ligeiro e Mercadorias)
            $categoria = categoria::findOne(['nome' => $dados[3]]);
            if (!$categoria) {
                $categoria = new categoria(['nome' => $dados[3]]);
                $categoria->save();
            }

            $viatura = new viatura();
            $viatura->matricula = $matricula;
            $viatura->marca = $dados[0];
            $viatura->modelo = $dados[1];
            $viatura->combustivel = $dados[2];
            $viatura->categoria_id = $categoria->id;
            $viatura->caracteristicas = $dados[4];
            $viatura->calendar_id = $dados[5];
            $viatura->estado = viatura::ESTADO_DISPONIVEL;
            //fotos de demonstracao versionadas em backend/web/img/viaturas (ver CREDITOS.txt)
            $viatura->foto = 'img/viaturas/' . $matricula . '.jpg';

            if ($viatura->save()) {
                echo "$matricula: criada ({$dados[0]} {$dados[1]}, categoria {$categoria->nome})\n";
            } else {
                echo "$matricula: erro (" . json_encode($viatura->getErrors(), JSON_UNESCAPED_UNICODE) . ")\n";
            }
        }
    }
}
