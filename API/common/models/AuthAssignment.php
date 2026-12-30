<?php

namespace common\models;

use Yii;

/**
 * Model da tabela auth_assignment, e aqui que o RBAC guarda o role de cada user
 *
 * @property string $item_name nome do role
 * @property string $user_id id do user
 * @property int|null $created_at data em que o role foi dado
 */
class AuthAssignment extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        //liga este model a tabela auth_assignment
        return 'auth_assignment';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            //o created_at pode ficar vazio
            [['created_at'], 'default', 'value' => null],
            //o role e o user tem de estar sempre preenchidos
            [['item_name', 'user_id'], 'required'],
            //o created_at e um numero (timestamp)
            [['created_at'], 'integer'],
            //os dois campos tem no maximo 64 caracteres
            [['item_name', 'user_id'], 'string', 'max' => 64],
            //nao da para dar o mesmo role duas vezes ao mesmo user
            [['item_name', 'user_id'], 'unique', 'targetAttribute' => ['item_name', 'user_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'item_name' => 'Role',
            'user_id' => 'Utilizador',
            'created_at' => 'Criado em',
        ];
    }

}
