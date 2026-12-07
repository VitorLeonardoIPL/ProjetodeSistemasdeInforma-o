<?php

namespace backend\models;

use Yii;
use yii\base\Model;
use yii\helpers\ArrayHelper;

/**
 * Formulario das permissoes de um role (nao tem tabela na BD, grava no RBAC)
 */
//fiz um model de formulario porque nao ha uma tabela minha para isto
//o rules() so aceita permissoes da lista e o guardar() grava no RBAC com o authManager
class PermissaoForm extends Model
{
    //permissoes que nao se podem mudar no ecra, para o admin nao ficar trancado fora
    const FIXAS = [
        'acederBackoffice', 'verUtilizador', 'criarUtilizador', 'editarUtilizador', 'eliminarUtilizador',
        'redefinirPassword', 'gerirPermissoes', 'configurarParametros', 'gerirServicosExternos',
    ];

    //o role que se esta a editar
    public $role;
    //as permissoes marcadas
    public $permissoes = [];

    public function rules()
    {
        return [
            //se desmarcar tudo fica uma lista vazia
            [['permissoes'], 'default', 'value' => []],
            //so aceita permissoes da lista, se vier outra coisa da erro
            [['permissoes'], 'in', 'range' => array_keys(self::permissaoList()), 'allowArray' => true],
        ];
    }

    public function attributeLabels()
    {
        return [
            'permissoes' => 'Permissões',
        ];
    }

    //permissoes que aparecem no form: nome => descricao, sem as fixas
    public static function permissaoList()
    {
        $lista = ArrayHelper::map(Yii::$app->authManager->getPermissions(), 'name', 'description');

        foreach (self::FIXAS as $nome) {
            unset($lista[$nome]);
        }

        return $lista;
    }

    //por no form as permissoes que o role ja tem
    public function carregarPermissoes()
    {
        $this->permissoes = array_keys(Yii::$app->authManager->getPermissionsByRole($this->role));
    }

    //gravar no RBAC o que foi marcado, quem grava e o authManager
    public function guardar()
    {
        $auth = Yii::$app->authManager;
        $role = $auth->getRole($this->role);
        $tem = $auth->getPermissionsByRole($this->role);

        foreach (array_keys(self::permissaoList()) as $nome) {
            $permissao = $auth->getPermission($nome);
            $marcou = in_array($nome, $this->permissoes);

            //marcou e ainda nao tinha, entao da a permissao
            if ($marcou && !isset($tem[$nome])) {
                $auth->addChild($role, $permissao);
            }

            //desmarcou e tinha, entao tira a permissao
            if (!$marcou && isset($tem[$nome])) {
                $auth->removeChild($role, $permissao);
            }
        }
    }
}
