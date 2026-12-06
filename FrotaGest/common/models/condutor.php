<?php

namespace common\models;

use Yii;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "condutor".
 *
 * @property int $id
 * @property int|null $utilizador_id
 * @property string $nome
 * @property string|null $telefone
 * @property int $ativo
 *
 * @property User $utilizador
 */
class condutor extends \yii\db\ActiveRecord
{
    public const ATIVO = 1;
    public const REMOVIDO = 0;

    //contas ativas com o role colaborador, para a lista do formulario
    public static function colaboradorList()
    {
        //ir buscar ao RBAC os ids de quem e colaborador (o nome do role vem da constante do User)
        $ids = Yii::$app->authManager->getUserIdsByRole(User::ROLE_COLABORADOR);
        $users = User::find()->where(['id' => $ids, 'status' => User::STATUS_ACTIVE])->orderBy('username')->all();

        //chave = id, valor = username
        return ArrayHelper::map($users, 'id', 'username');
    }

    //nomes para mostrar em vez do 1 e do 0
    public static function ativoLabels()
    {
        return [
            self::ATIVO => 'Ativo',
            self::REMOVIDO => 'Removido',
        ];
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'condutor';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['telefone'], 'default', 'value' => null],
            [['ativo'], 'default', 'value' => 1],
            [['utilizador_id', 'nome'], 'required'],
            //tem de ser uma conta de colaborador
            [['utilizador_id'], 'in', 'range' => array_keys(self::colaboradorList())],
            //cada conta so pode ter um condutor
            [['utilizador_id'], 'unique'],
            [['ativo'], 'integer'],
            [['ativo'], 'in', 'range' => array_keys(self::ativoLabels())],
            [['nome', 'telefone'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'utilizador_id' => 'Conta de colaborador',
            'nome' => 'Nome',
            'telefone' => 'Telefone',
            'ativo' => 'Estado',
        ];
    }

    //o condutor pertence a uma conta
    public function getUtilizador()
    {
        return $this->hasOne(User::class, ['id' => 'utilizador_id']);
    }

}
