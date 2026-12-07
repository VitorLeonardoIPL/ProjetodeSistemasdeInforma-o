<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "atribuicao".
 *
 * @property int $id
 * @property int $requisicao_id
 * @property int $viatura_id
 * @property int $aprovada_por
 * @property string $data_atribuicao
 *
 * @property User $aprovadaPor
 * @property checklist[] $checklists
 * @property fatura_combustivel[] $faturaCombustivels
 * @property requisicao $requisicao
 * @property viatura $viatura
 */
class atribuicao extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'atribuicao';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['requisicao_id', 'viatura_id', 'aprovada_por', 'data_atribuicao'], 'required'],
            [['requisicao_id', 'viatura_id', 'aprovada_por'], 'integer'],
            [['data_atribuicao'], 'date', 'format' => 'php:Y-m-d H:i:s'],
            //ver outra vez a viatura antes de gravar
            [['viatura_id'], 'validarViatura'],
            [['aprovada_por'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['aprovada_por' => 'id']],
            [['requisicao_id'], 'exist', 'skipOnError' => true, 'targetClass' => requisicao::class, 'targetAttribute' => ['requisicao_id' => 'id']],
            [['viatura_id'], 'exist', 'skipOnError' => true, 'targetClass' => viatura::class, 'targetAttribute' => ['viatura_id' => 'id']],
        ];
    }

    //a viatura tem de ser da categoria pedida e estar livre nas datas do pedido
    public function validarViatura($attribute, $params)
    {
        $viatura = viatura::findOne($this->viatura_id);
        $requisicao = requisicao::findOne($this->requisicao_id);

        //se nao existirem, as regras exist ja dao o erro
        if (!$viatura || !$requisicao) {
            return;
        }

        if ($viatura->categoria_id != $requisicao->categoria_id) {
            $this->addError($attribute, 'A viatura não é da categoria pedida.');
        } elseif (!$viatura->estaLivre($requisicao->data_inicio, $requisicao->data_fim)) {
            $this->addError($attribute, 'A viatura não está livre nestas datas.');
        }
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'requisicao_id' => 'Requisicao ID',
            'viatura_id' => 'Viatura',
            'aprovada_por' => 'Aprovada Por',
            'data_atribuicao' => 'Data Atribuicao',
        ];
    }

    /**
     * Gets query for [[AprovadaPor]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAprovadaPor()
    {
        return $this->hasOne(User::class, ['id' => 'aprovada_por']);
    }

    /**
     * Gets query for [[Checklists]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChecklists()
    {
        return $this->hasMany(checklist::class, ['atribuicao_id' => 'id']);
    }

    /**
     * Gets query for [[FaturaCombustivels]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFaturaCombustivels()
    {
        return $this->hasMany(fatura_combustivel::class, ['atribuicao_id' => 'id']);
    }

    /**
     * Gets query for [[Requisicao]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRequisicao()
    {
        return $this->hasOne(requisicao::class, ['id' => 'requisicao_id']);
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
