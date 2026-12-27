<?php

namespace common\models;

//uma linha = um user marcou uma viatura como favorita
class favorito extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'favorito';
    }

    public function rules()
    {
        return [
            [['utilizador_id', 'viatura_id'], 'required'],
            [['utilizador_id', 'viatura_id'], 'integer'],
            //so viaturas que existem
            [['viatura_id'], 'exist', 'targetClass' => viatura::class, 'targetAttribute' => ['viatura_id' => 'id']],
        ];
    }
}
