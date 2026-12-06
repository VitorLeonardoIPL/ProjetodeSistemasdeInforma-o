<?php

namespace backend\models;

use common\models\perfil;
use common\models\User;
use Yii;
use yii\base\Model;

/**
 * Form para criar e editar utilizadores no backoffice
 */
class UserForm extends Model
{
    public $username;
    public $email;
    public $password;
    public $role;
    public $status;

    private $_user;

    //se vier um $user e para editar, se nao vier e um novo
    public function __construct($user = null, $config = [])
    {
        $this->_user = $user ?: new User();
        if (!$this->_user->isNewRecord) {
            $this->username = $this->_user->username;
            $this->email = $this->_user->email;
            $this->status = $this->_user->status;
            //vai buscar o role do user ao RBAC
            $this->role = $this->_user->getRole();
        } else {
            $this->status = User::STATUS_ACTIVE;
        }
        parent::__construct($config);
    }

    //lista dos roles que estao no RBAC, serve para o dropdown do form
    public static function roleList()
    {
        $lista = [];
        foreach (Yii::$app->authManager->getRoles() as $role) {
            $lista[$role->name] = $role->name;
        }

        return $lista;
    }

    public function rules()
    {
        return [
            [['username', 'email'], 'trim'],
            [['username', 'email', 'status', 'role'], 'required'],
            [['username', 'email'], 'string', 'max' => 255],
            ['email', 'email'],
            //username e email nao se repetem (quando edito ignora o proprio user)
            [['username', 'email'], 'unique', 'targetClass' => User::class, 'filter' => function ($query) {
                if (!$this->_user->isNewRecord) {
                    $query->andWhere(['not', ['id' => $this->_user->id]]);
                }
            }],
            //a password so e obrigatoria num user novo
            ['password', 'required', 'when' => function () {
                return $this->_user->isNewRecord;
            }],
            ['password', 'string', 'min' => 8],
            ['status', 'in', 'range' => array_keys(User::statusLabels())],
            ['role', 'in', 'range' => array_keys(self::roleList())],
        ];
    }

    public function attributeLabels()
    {
        return [
            'username' => 'Username',
            'email' => 'Email',
            'password' => 'Password',
            'role' => 'Role',
            'status' => 'Estado',
        ];
    }

    public function save()
    {
        if (!$this->validate()) {
            return null;
        }
        $user = $this->_user;
        $user->username = $this->username;
        $user->email = $this->email;
        $user->status = $this->status;
        //se o campo ficar vazio a password fica igual
        if ($this->password) {
            $user->setPassword($this->password);
        }
        if ($user->isNewRecord) {
            $user->generateAuthKey();
        }

        //transacao: se alguma coisa falhar nao grava nada
        $transacao = Yii::$app->db->beginTransaction();
        try {
            $user->save(false);

            //se ainda nao tem perfil cria um, com o nome igual ao username
            $perfil = perfil::findOne(['user_id' => $user->id]);
            if (!$perfil) {
                $perfil = new perfil(['user_id' => $user->id, 'nome' => $user->username]);
                if (!$perfil->save()) {
                    throw new \Exception('Perfil invalido');
                }
            }

            //tira o role antigo e da o novo
            $auth = Yii::$app->authManager;
            $auth->revokeAll($user->id);
            //ir buscar o role que foi escolhido no formulario
            $defaultRole = $auth->getRole($this->role);

            //se o role nao existe da erro, o catch faz o rollBack e nao grava nada
            if ($defaultRole === null) {
                throw new \Exception('O role nao existe');
            }

            //dar o role ao user, o (int) e para o id ser um numero
            $auth->assign($defaultRole, (int) $user->getId());

            $transacao->commit();
        } catch (\Throwable $e) {
            $transacao->rollBack();
            $this->addError('role', 'Nao foi possivel gravar o utilizador.');

            return null;
        }

        return $user;
    }
}
