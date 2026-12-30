<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "manutencao".
 *
 * @property int $id
 * @property int $viatura_id
 * @property int|null $tecnico_id
 * @property string $data
 * @property string $tipo
 * @property int|null $km
 * @property float|null $horas_trabalho
 * @property string|null $descricao
 * @property string $estado
 * @property string|null $trabalho_feito
 *
 * @property User $tecnico
 * @property viatura $viatura
 */
class manutencao extends \yii\db\ActiveRecord
{
    public const ESTADO_EM_CURSO = 'em curso';
    public const ESTADO_CONCLUIDA = 'concluida';

    //nomes dos estados para mostrar no ecra
    public static function estadoLabels()
    {
        return [
            self::ESTADO_EM_CURSO => 'Em curso',
            self::ESTADO_CONCLUIDA => 'Concluída',
        ];
    }

    //tipos de intervencao que aparecem na lista
    public static function tipoList()
    {
        return [
            'Revisão' => 'Revisão',
            'Reparação' => 'Reparação',
            'Pneus' => 'Pneus',
            'Inspeção' => 'Inspeção',
        ];
    }

    //nao deixar registar intervencoes em viaturas removidas
    public function validarViatura($attribute)
    {
        if ($this->viatura && $this->viatura->estado == viatura::ESTADO_APAGADA) {
            $this->addError($attribute, 'A viatura foi removida.');
        }
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'manutencao';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tecnico_id', 'horas_trabalho', 'trabalho_feito'], 'default', 'value' => null],
            //quando se regista fica logo em curso
            [['estado'], 'default', 'value' => self::ESTADO_EM_CURSO],
            [['viatura_id', 'data', 'tipo', 'km', 'descricao'], 'required'],
            [['viatura_id', 'tecnico_id'], 'integer'],
            //os km e as horas nao podem ser negativos
            [['km'], 'integer', 'min' => 0],
            [['horas_trabalho'], 'number', 'min' => 0],
            [['data'], 'date', 'format' => 'php:Y-m-d'],
            [['tipo'], 'in', 'range' => array_keys(self::tipoList())],
            [['estado'], 'in', 'range' => array_keys(self::estadoLabels())],
            [['descricao'], 'string', 'max' => 255],
            [['trabalho_feito'], 'string'],
            [['tecnico_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['tecnico_id' => 'id']],
            [['viatura_id'], 'exist', 'skipOnError' => true, 'targetClass' => viatura::class, 'targetAttribute' => ['viatura_id' => 'id']],
            [['viatura_id'], 'validarViatura'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'viatura_id' => 'Viatura',
            'tecnico_id' => 'Técnico',
            'data' => 'Data',
            'tipo' => 'Tipo',
            'km' => 'Quilómetros',
            'horas_trabalho' => 'Horas de trabalho',
            'descricao' => 'Descrição',
            'estado' => 'Estado',
            'trabalho_feito' => 'Trabalho feito',
        ];
    }

    /**
     * Gets query for [[Tecnico]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTecnico()
    {
        return $this->hasOne(User::class, ['id' => 'tecnico_id']);
    }

    /**
     * Gets query for [[Viatura]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getViatura()
    {
        return $this->hasOne(viatura::class, ['id' => 'viatura_id']);
    }

}
