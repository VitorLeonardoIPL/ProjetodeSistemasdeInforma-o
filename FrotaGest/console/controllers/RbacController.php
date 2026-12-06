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
        $acederApp->description = 'Login na app (API)';
        $auth->add($acederApp);

        //o que o colaborador pode fazer
        $verCatalogo = $auth->createPermission('verCatalogo');
        $verCatalogo->description = 'Catalogo e calendario de disponibilidade';
        $auth->add($verCatalogo);

        $criarRequisicao = $auth->createPermission('criarRequisicao');
        $criarRequisicao->description = 'Submeter pedido (inclui sugestao de periodo)';
        $auth->add($criarRequisicao);

        //estas usam a regra do dono
        $verPropriaRequisicao = $auth->createPermission('verPropriaRequisicao');
        $verPropriaRequisicao->description = 'Ver os proprios pedidos e o detalhe';
        $verPropriaRequisicao->ruleName = $rule->name;
        $auth->add($verPropriaRequisicao);

        $cancelarRequisicao = $auth->createPermission('cancelarRequisicao');
        $cancelarRequisicao->description = 'Cancelar um pedido proprio pendente';
        $cancelarRequisicao->ruleName = $rule->name;
        $auth->add($cancelarRequisicao);

        $registarChecklist = $auth->createPermission('registarChecklist');
        $registarChecklist->description = 'Check-in/out, km, fotos, QR';
        $registarChecklist->ruleName = $rule->name;
        $auth->add($registarChecklist);

        $anexarFatura = $auth->createPermission('anexarFatura');
        $anexarFatura->description = 'Anexar fatura de combustivel';
        $anexarFatura->ruleName = $rule->name;
        $auth->add($anexarFatura);

        //o que o coordenador de frota pode fazer
        $verRequisicao = $auth->createPermission('verRequisicao');
        $verRequisicao->description = 'Lista e detalhe de todas as requisicoes';
        $auth->add($verRequisicao);

        $aprovarRequisicao = $auth->createPermission('aprovarRequisicao');
        $aprovarRequisicao->description = 'Ver pendentes e aprovar';
        $auth->add($aprovarRequisicao);

        $recusarRequisicao = $auth->createPermission('recusarRequisicao');
        $recusarRequisicao->description = 'Recusar com motivo';
        $auth->add($recusarRequisicao);

        $atribuirViatura = $auth->createPermission('atribuirViatura');
        $atribuirViatura->description = 'Atribuir viatura e condutor';
        $auth->add($atribuirViatura);

        //categorias, viaturas e condutores, separei em ver, criar, editar e eliminar
        $verCategoria = $auth->createPermission('verCategoria');
        $verCategoria->description = 'Lista e detalhe de categorias';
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
        $verViatura->description = 'Lista e detalhe de viaturas';
        $auth->add($verViatura);

        $criarViatura = $auth->createPermission('criarViatura');
        $criarViatura->description = 'Criar viaturas';
        $auth->add($criarViatura);

        $editarViatura = $auth->createPermission('editarViatura');
        $editarViatura->description = 'Editar viaturas e codigo QR';
        $auth->add($editarViatura);

        $eliminarViatura = $auth->createPermission('eliminarViatura');
        $eliminarViatura->description = 'Eliminar viaturas';
        $auth->add($eliminarViatura);

        $verCondutor = $auth->createPermission('verCondutor');
        $verCondutor->description = 'Lista e detalhe de condutores';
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
        $gerirDocumentos->description = 'Seguro, inspecao, IUC e documentos a expirar';
        $auth->add($gerirDocumentos);

        $configurarAlertas = $auth->createPermission('configurarAlertas');
        $configurarAlertas->description = 'Antecedencia dos alertas';
        $auth->add($configurarAlertas);

        $verFaturas = $auth->createPermission('verFaturas');
        $verFaturas->description = 'Faturas de combustivel';
        $auth->add($verFaturas);

        $verDashboard = $auth->createPermission('verDashboard');
        $verDashboard->description = 'Ocupacao e viaturas paradas';
        $auth->add($verDashboard);

        $verTrilhaAprovacoes = $auth->createPermission('verTrilhaAprovacoes');
        $verTrilhaAprovacoes->description = 'Quem aprovou ou recusou cada pedido';
        $auth->add($verTrilhaAprovacoes);

        $verMapa = $auth->createPermission('verMapa');
        $verMapa->description = 'Mapa e rotas';
        $auth->add($verMapa);

        //o que o tecnico de manutencao pode fazer
        $registarManutencao = $auth->createPermission('registarManutencao');
        $registarManutencao->description = 'Registar intervencao, pecas e custos';
        $auth->add($registarManutencao);

        $editarManutencao = $auth->createPermission('editarManutencao');
        $editarManutencao->description = 'Editar pecas e custos';
        $auth->add($editarManutencao);

        $concluirManutencao = $auth->createPermission('concluirManutencao');
        $concluirManutencao->description = 'Concluir manutencao (viatura fica disponivel)';
        $auth->add($concluirManutencao);

        $verHistoricoManutencoes = $auth->createPermission('verHistoricoManutencoes');
        $verHistoricoManutencoes->description = 'Historico por viatura';
        $auth->add($verHistoricoManutencoes);

        //o que o administrador pode fazer
        $verUtilizador = $auth->createPermission('verUtilizador');
        $verUtilizador->description = 'Lista e detalhe de contas';
        $auth->add($verUtilizador);

        $criarUtilizador = $auth->createPermission('criarUtilizador');
        $criarUtilizador->description = 'Criar contas e atribuir role';
        $auth->add($criarUtilizador);

        $editarUtilizador = $auth->createPermission('editarUtilizador');
        $editarUtilizador->description = 'Editar, reativar contas e mudar role';
        $auth->add($editarUtilizador);

        $eliminarUtilizador = $auth->createPermission('eliminarUtilizador');
        $eliminarUtilizador->description = 'Remover contas';
        $auth->add($eliminarUtilizador);

        $redefinirPassword = $auth->createPermission('redefinirPassword');
        $redefinirPassword->description = 'Enviar reset de palavra-passe';
        $auth->add($redefinirPassword);

        $gerirPermissoes = $auth->createPermission('gerirPermissoes');
        $gerirPermissoes->description = 'Permissoes por role';
        $auth->add($gerirPermissoes);

        $configurarParametros = $auth->createPermission('configurarParametros');
        $configurarParametros->description = 'Parametros do sistema';
        $auth->add($configurarParametros);

        $gerirServicosExternos = $auth->createPermission('gerirServicosExternos');
        $gerirServicosExternos->description = 'Google Calendar e FCM, testar ligacao';
        $auth->add($gerirServicosExternos);

        $verLogs = $auth->createPermission('verLogs');
        $verLogs->description = 'Logs de auditoria e erros';
        $auth->add($verLogs);

        $verEstadoSistema = $auth->createPermission('verEstadoSistema');
        $verEstadoSistema->description = 'Estado dos servicos';
        $auth->add($verEstadoSistema);

        //esta todos tem
        $verNotificacoes = $auth->createPermission('verNotificacoes');
        $verNotificacoes->description = 'Proprias notificacoes';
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
