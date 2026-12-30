<?php


namespace console\controllers;

use common\models\User;
use common\rbac\IsRequisicaoOwnerRule;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;

class RbacController extends Controller
{
    // php yii rbac/init
    //devolve um numero (o codigo de saida do comando), 0 quer dizer que correu bem
    public function actionInit(): int
    {
        //sem o authManager configurado nao da para continuar
        if (!Yii::$app->has('authManager')) {
            //escreve o erro no terminal e acaba com o codigo de erro
            $this->stderr("O componente authManager nao esta configurado.\n");

            return ExitCode::UNSPECIFIED_ERROR;
        }

        //authManager e o componente do Yii que trata do RBAC
        $auth = Yii::$app->authManager;

        //guarda os roles de cada user antes de limpar, senao perdiam-se
        $atribuicoes = [];
        foreach ($auth->getRoles() as $role) {
            foreach ($auth->getUserIdsByRole($role->name) as $userId) {
                $atribuicoes[$userId] = $role->name;
            }
        }
        //apaga tudo do RBAC para poder correr o comando outra vez
        $auth->removeAll();

        //regra para o user so mexer nas requisicoes dele
        $rule = new IsRequisicaoOwnerRule();
        $auth->add($rule);

        //permissoes para entrar em cada parte (front, back e app)
        $acederFrontoffice = $auth->createPermission('acederFrontoffice');
        $acederFrontoffice->description = 'Aceder ao front-office';
        $auth->add($acederFrontoffice);

        $acederBackoffice = $auth->createPermission('acederBackoffice');
        $acederBackoffice->description = 'Aceder ao back-office';
        $auth->add($acederBackoffice);

        $acederApp = $auth->createPermission('acederApp');
        $acederApp->description = 'Entrar na app';
        $auth->add($acederApp);

        //o que o colaborador pode fazer
        $verCatalogo = $auth->createPermission('verCatalogo');
        $verCatalogo->description = 'Ver o catálogo e a disponibilidade';
        $auth->add($verCatalogo);

        $criarRequisicao = $auth->createPermission('criarRequisicao');
        $criarRequisicao->description = 'Submeter pedidos';
        $auth->add($criarRequisicao);

        //estas usam a regra do dono
        $verPropriaRequisicao = $auth->createPermission('verPropriaRequisicao');
        $verPropriaRequisicao->description = 'Ver os próprios pedidos';
        $verPropriaRequisicao->ruleName = $rule->name;
        $auth->add($verPropriaRequisicao);

        $cancelarRequisicao = $auth->createPermission('cancelarRequisicao');
        $cancelarRequisicao->description = 'Cancelar um pedido próprio';
        $cancelarRequisicao->ruleName = $rule->name;
        $auth->add($cancelarRequisicao);

        $registarChecklist = $auth->createPermission('registarChecklist');
        $registarChecklist->description = 'Registar checklists';
        $registarChecklist->ruleName = $rule->name;
        $auth->add($registarChecklist);

        $anexarFatura = $auth->createPermission('anexarFatura');
        $anexarFatura->description = 'Anexar faturas de combustível';
        $anexarFatura->ruleName = $rule->name;
        $auth->add($anexarFatura);

        //o que o coordenador de frota pode fazer
        $verRequisicao = $auth->createPermission('verRequisicao');
        $verRequisicao->description = 'Ver requisições';
        $auth->add($verRequisicao);

        $aprovarRequisicao = $auth->createPermission('aprovarRequisicao');
        $aprovarRequisicao->description = 'Aprovar requisições';
        $auth->add($aprovarRequisicao);

        $recusarRequisicao = $auth->createPermission('recusarRequisicao');
        $recusarRequisicao->description = 'Recusar requisições';
        $auth->add($recusarRequisicao);

        $atribuirViatura = $auth->createPermission('atribuirViatura');
        $atribuirViatura->description = 'Atribuir viaturas';
        $auth->add($atribuirViatura);

        //categorias, viaturas e condutores, separei em ver, criar, editar e eliminar
        $verCategoria = $auth->createPermission('verCategoria');
        $verCategoria->description = 'Ver categorias';
        $auth->add($verCategoria);

        $criarCategoria = $auth->createPermission('criarCategoria');
        $criarCategoria->description = 'Criar categorias';
        $auth->add($criarCategoria);

        $editarCategoria = $auth->createPermission('editarCategoria');
        $editarCategoria->description = 'Editar categorias';
        $auth->add($editarCategoria);

        $eliminarCategoria = $auth->createPermission('eliminarCategoria');
        $eliminarCategoria->description = 'Eliminar categorias';
        $auth->add($eliminarCategoria);

        $verViatura = $auth->createPermission('verViatura');
        $verViatura->description = 'Ver viaturas';
        $auth->add($verViatura);

        $criarViatura = $auth->createPermission('criarViatura');
        $criarViatura->description = 'Criar viaturas';
        $auth->add($criarViatura);

        $editarViatura = $auth->createPermission('editarViatura');
        $editarViatura->description = 'Editar viaturas';
        $auth->add($editarViatura);

        $eliminarViatura = $auth->createPermission('eliminarViatura');
        $eliminarViatura->description = 'Eliminar viaturas';
        $auth->add($eliminarViatura);

        $verCondutor = $auth->createPermission('verCondutor');
        $verCondutor->description = 'Ver condutores';
        $auth->add($verCondutor);

        $criarCondutor = $auth->createPermission('criarCondutor');
        $criarCondutor->description = 'Criar condutores';
        $auth->add($criarCondutor);

        $editarCondutor = $auth->createPermission('editarCondutor');
        $editarCondutor->description = 'Editar condutores';
        $auth->add($editarCondutor);

        $eliminarCondutor = $auth->createPermission('eliminarCondutor');
        $eliminarCondutor->description = 'Eliminar condutores';
        $auth->add($eliminarCondutor);

        $gerirDocumentos = $auth->createPermission('gerirDocumentos');
        $gerirDocumentos->description = 'Gerir documentos legais';
        $auth->add($gerirDocumentos);

        $configurarAlertas = $auth->createPermission('configurarAlertas');
        $configurarAlertas->description = 'Configurar alertas';
        $auth->add($configurarAlertas);

        $verFaturas = $auth->createPermission('verFaturas');
        $verFaturas->description = 'Ver faturas de combustível';
        $auth->add($verFaturas);

        $verDashboard = $auth->createPermission('verDashboard');
        $verDashboard->description = 'Ver o dashboard de ocupação';
        $auth->add($verDashboard);

        $verTrilhaAprovacoes = $auth->createPermission('verTrilhaAprovacoes');
        $verTrilhaAprovacoes->description = 'Ver quem aprovou ou recusou';
        $auth->add($verTrilhaAprovacoes);

        $verMapa = $auth->createPermission('verMapa');
        $verMapa->description = 'Ver o mapa';
        $auth->add($verMapa);

        //o que o tecnico de manutencao pode fazer
        $registarManutencao = $auth->createPermission('registarManutencao');
        $registarManutencao->description = 'Registar intervenções';
        $auth->add($registarManutencao);

        $editarManutencao = $auth->createPermission('editarManutencao');
        $editarManutencao->description = 'Escrever o trabalho feito';
        $auth->add($editarManutencao);

        $concluirManutencao = $auth->createPermission('concluirManutencao');
        $concluirManutencao->description = 'Concluir intervenções';
        $auth->add($concluirManutencao);

        $verHistoricoManutencoes = $auth->createPermission('verHistoricoManutencoes');
        $verHistoricoManutencoes->description = 'Ver o histórico de manutenções';
        $auth->add($verHistoricoManutencoes);

        //o que o administrador pode fazer
        $verUtilizador = $auth->createPermission('verUtilizador');
        $verUtilizador->description = 'Ver contas';
        $auth->add($verUtilizador);

        $criarUtilizador = $auth->createPermission('criarUtilizador');
        $criarUtilizador->description = 'Criar contas';
        $auth->add($criarUtilizador);

        $editarUtilizador = $auth->createPermission('editarUtilizador');
        $editarUtilizador->description = 'Editar contas';
        $auth->add($editarUtilizador);

        $eliminarUtilizador = $auth->createPermission('eliminarUtilizador');
        $eliminarUtilizador->description = 'Remover contas';
        $auth->add($eliminarUtilizador);

        $redefinirPassword = $auth->createPermission('redefinirPassword');
        $redefinirPassword->description = 'Redefinir palavras-passe';
        $auth->add($redefinirPassword);

        $gerirPermissoes = $auth->createPermission('gerirPermissoes');
        $gerirPermissoes->description = 'Gerir permissões';
        $auth->add($gerirPermissoes);

        $configurarParametros = $auth->createPermission('configurarParametros');
        $configurarParametros->description = 'Configurar parâmetros';
        $auth->add($configurarParametros);

        $gerirServicosExternos = $auth->createPermission('gerirServicosExternos');
        $gerirServicosExternos->description = 'Gerir serviços externos';
        $auth->add($gerirServicosExternos);

        $verLogs = $auth->createPermission('verLogs');
        $verLogs->description = 'Ver logs';
        $auth->add($verLogs);

        $verEstadoSistema = $auth->createPermission('verEstadoSistema');
        $verEstadoSistema->description = 'Ver o estado do sistema';
        $auth->add($verEstadoSistema);

        //esta todos tem
        $verNotificacoes = $auth->createPermission('verNotificacoes');
        $verNotificacoes->description = 'Ver as próprias notificações';
        $auth->add($verNotificacoes);

        //agora crio os roles e dou as permissoes (como esta na tabela do PDF)
        //o admin nao fica com as permissoes dos outros
        //os nomes dos roles vem das constantes do model User
        $colaborador = $auth->createRole(User::ROLE_COLABORADOR);
        $auth->add($colaborador);
        $auth->addChild($colaborador, $acederFrontoffice);
        $auth->addChild($colaborador, $acederApp);
        $auth->addChild($colaborador, $verCatalogo);
        $auth->addChild($colaborador, $criarRequisicao);
        $auth->addChild($colaborador, $verPropriaRequisicao);
        $auth->addChild($colaborador, $cancelarRequisicao);
        $auth->addChild($colaborador, $registarChecklist);
        $auth->addChild($colaborador, $anexarFatura);
        $auth->addChild($colaborador, $verNotificacoes);

        $coordenador = $auth->createRole(User::ROLE_COORDENADOR);
        $auth->add($coordenador);
        $auth->addChild($coordenador, $acederBackoffice);
        $auth->addChild($coordenador, $acederApp);
        $auth->addChild($coordenador, $verRequisicao);
        $auth->addChild($coordenador, $aprovarRequisicao);
        $auth->addChild($coordenador, $recusarRequisicao);
        $auth->addChild($coordenador, $atribuirViatura);
        $auth->addChild($coordenador, $verCategoria);
        $auth->addChild($coordenador, $criarCategoria);
        $auth->addChild($coordenador, $editarCategoria);
        $auth->addChild($coordenador, $eliminarCategoria);
        $auth->addChild($coordenador, $verViatura);
        $auth->addChild($coordenador, $criarViatura);
        $auth->addChild($coordenador, $editarViatura);
        $auth->addChild($coordenador, $eliminarViatura);
        $auth->addChild($coordenador, $verCondutor);
        $auth->addChild($coordenador, $criarCondutor);
        $auth->addChild($coordenador, $editarCondutor);
        $auth->addChild($coordenador, $eliminarCondutor);
        $auth->addChild($coordenador, $gerirDocumentos);
        $auth->addChild($coordenador, $configurarAlertas);
        $auth->addChild($coordenador, $verFaturas);
        $auth->addChild($coordenador, $verDashboard);
        $auth->addChild($coordenador, $verTrilhaAprovacoes);
        $auth->addChild($coordenador, $verMapa);
        $auth->addChild($coordenador, $verNotificacoes);

        $tecnico = $auth->createRole(User::ROLE_TECNICO);
        $auth->add($tecnico);
        $auth->addChild($tecnico, $acederBackoffice);
        //o tecnico pode ver e editar viaturas mas nao criar nem eliminar
        $auth->addChild($tecnico, $verViatura);
        $auth->addChild($tecnico, $editarViatura);
        $auth->addChild($tecnico, $registarManutencao);
        $auth->addChild($tecnico, $editarManutencao);
        $auth->addChild($tecnico, $concluirManutencao);
        $auth->addChild($tecnico, $verHistoricoManutencoes);
        $auth->addChild($tecnico, $verNotificacoes);

        $administrador = $auth->createRole(User::ROLE_ADMINISTRADOR);
        $auth->add($administrador);
        $auth->addChild($administrador, $acederBackoffice);
        $auth->addChild($administrador, $acederApp);
        $auth->addChild($administrador, $verUtilizador);
        $auth->addChild($administrador, $criarUtilizador);
        $auth->addChild($administrador, $editarUtilizador);
        $auth->addChild($administrador, $eliminarUtilizador);
        $auth->addChild($administrador, $redefinirPassword);
        $auth->addChild($administrador, $gerirPermissoes);
        $auth->addChild($administrador, $configurarParametros);
        $auth->addChild($administrador, $gerirServicosExternos);
        $auth->addChild($administrador, $verLogs);
        $auth->addChild($administrador, $verEstadoSistema);
        $auth->addChild($administrador, $verNotificacoes);

        //volta a dar a cada user o role que ja tinha
        foreach ($atribuicoes as $userId => $nomeRole) {
            if ($role = $auth->getRole($nomeRole)) {
                $auth->assign($role, $userId);
            }
        }

        echo "RBAC criado: 4 roles e 46 permissoes.\n";
        echo "Atribuicoes repostas: " . count($atribuicoes) . ".\n";

        //correu tudo bem
        return ExitCode::OK;
    }
}
