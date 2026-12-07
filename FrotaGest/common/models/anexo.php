<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "anexo".
 *
 * @property int $id
 * @property int $viatura_id
 * @property int|null $checklist_id
 * @property string $categoria
 * @property string $tipo
 * @property string $ficheiro
 * @property string|null $data_validade
 * @property string $data_registo
 *
 * @property checklist $checklist
 * @property viatura $viatura
 */
class anexo extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'anexo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['checklist_id', 'data_validade'], 'default', 'value' => null],
            [['viatura_id', 'categoria', 'tipo', 'ficheiro', 'data_registo'], 'required'],
            [['viatura_id', 'checklist_id'], 'integer'],
            [['data_validade'], 'date', 'format' => 'php:Y-m-d'],
            [['data_registo'], 'date', 'format' => 'php:Y-m-d H:i:s'],
            [['categoria', 'tipo', 'ficheiro'], 'string', 'max' => 255],
            [['checklist_id'], 'exist', 'skipOnError' => true, 'targetClass' => checklist::class, 'targetAttribute' => ['checklist_id' => 'id']],
            [['viatura_id'], 'exist', 'skipOnError' => true, 'targetClass' => viatura::class, 'targetAttribute' => ['viatura_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'viatura_id' => 'Viatura ID',
            'checklist_id' => 'Checklist ID',
            'categoria' => 'Categoria',
            'tipo' => 'Tipo',
            'ficheiro' => 'Ficheiro',
            'data_validade' => 'Data Validade',
            'data_registo' => 'Data Registo',
        ];
    }

    /**
     * Gets query for [[Checklist]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChecklist()
    {
        return $this->hasOne(checklist::class, ['id' => 'checklist_id']);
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
