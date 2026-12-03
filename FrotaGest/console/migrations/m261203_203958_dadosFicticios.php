<?php

use yii\db\Migration;
use yii\db\Query;

class m261203_203958_dadosFicticios extends Migration
{
    private const USERS = [
        'admin.demo' => [
            'email' => 'admin.demo@example.com',
            'role'  => 'administrador',
        ],
        'gestor.demo' => [
            'email' => 'gestor.demo@example.com',
            'role'  => 'coordenador',
        ],
        'condutor.demo' => [
            'email' => 'condutor.demo@example.com',
            'role'  => 'tecnico',
        ],
        'utilizador.demo' => [
            'email' => 'utilizador.demo@example.com',
            'role'  => 'colaborador',
        ],
    ];

    public function safeUp(): void
    {
        $auth = Yii::$app->authManager;
        $security = Yii::$app->security;
        $roles = [];

        foreach (self::USERS as $dados) {
            $nomeRole = $dados['role'];
            $role = $auth->getRole($nomeRole);

            if ($role === null) {
                throw new \RuntimeException(
                    "A role '{$nomeRole}' ainda não existe no RBAC do FrotaGest."
                );
            }

            $roles[$nomeRole] = $role;
        }

        $now = time();

        foreach (self::USERS as $username => $dados) {
            $this->insert('{{%user}}', [
                'username'             => $username,
                'email'                => $dados['email'],
                'auth_key'             => $security->generateRandomString(32),
                'password_hash'        => $security->generatePasswordHash('FrotaDemo2026!'),
                'password_reset_token' => null,
                'verification_token'   => null,
                'status'               => 10,
                'created_at'           => $now,
                'updated_at'           => $now,
            ]);

            $userId = $this->db->getLastInsertID();
            $auth->assign($roles[$dados['role']], $userId);
        }
    }

    public function safeDown(): void
    {
        $auth = Yii::$app->authManager;

        foreach (self::USERS as $username => $dados) {
            $userId = (new Query())
                ->select('id')
                ->from('{{%user}}')
                ->where([
                    'username' => $username,
                    'email'    => $dados['email'],
                ])
                ->scalar($this->db);

            if ($userId === false) {
                continue;
            }

            $auth->revokeAll($userId);
            $this->delete('{{%user}}', ['id' => $userId]);
        }
    }
}