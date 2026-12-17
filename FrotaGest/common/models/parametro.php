<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "parametro".
 *
 * @property int $id
 * @property int|null $atualizado_por
 * @property string $chave
 * @property string $valor
 * @property string $atualizado_em
 *
 * @property User $atualizadoPor
 */
class parametro extends \yii\db\ActiveRecord
{


    //ir buscar o valor de um parametro pela chave, se nao existir devolve o $padrao
    //usa-se assim: parametro::valor('requisicao_duracao_max_dias', 15)
    public static function valor($chave, $padrao = null)
    {
        $parametro = self::findOne(['chave' => $chave]);

        if ($parametro === null) {
            return $padrao;
        }

        return $parametro->valor;
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'parametro';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['atualizado_por'], 'default', 'value' => null],
            [['atualizado_por'], 'integer'],
            [['chave', 'valor', 'atualizado_em'], 'required'],
            [['atualizado_em'], 'date', 'format' => 'php:Y-m-d H:i:s'],
            [['chave', 'valor'], 'string', 'max' => 255],
            [['chave'], 'unique'],
            [['atualizado_por'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['atualizado_por' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'atualizado_por' => 'Atualizado Por',
            'chave' => 'Chave',
            'valor' => 'Valor',
            'atualizado_em' => 'Atualizado Em',
        ];
    }

    /**
     * Gets query for [[AtualizadoPor]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAtualizadoPor()
    {
        return $this->hasOne(User::class, ['id' => 'atualizado_por']);
    }

}
