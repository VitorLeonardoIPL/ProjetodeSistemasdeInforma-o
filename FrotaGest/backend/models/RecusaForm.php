<?php

namespace backend\models;

use yii\base\Model;

/**
 * Formulario para recusar um pedido (nao tem tabela na BD)
 */
class RecusaForm extends Model
{
    public $motivo;
    public $detalhe;

    //motivos que aparecem na lista
    public static function motivoList()
    {
        return [
            'Sem viaturas disponíveis' => 'Sem viaturas disponíveis',
            'Datas não compatíveis' => 'Datas não compatíveis',
            'Pedido com informação em falta' => 'Pedido com informação em falta',
            'Outro' => 'Outro',
        ];
    }

    public function rules()
    {
        return [
            //o motivo e obrigatorio e tem de ser um da lista
            [['motivo'], 'required', 'message' => 'Escolhe o motivo da recusa.'],
            [['motivo'], 'in', 'range' => array_keys(self::motivoList())],
            //tirar os espacos do inicio e do fim
            [['detalhe'], 'trim'],
            //o detalhe so e obrigatorio quando escolhe Outro
            [['detalhe'], 'required', 'when' => function ($model) {
                return $model->motivo == 'Outro';
            }, 'enableClientValidation' => false, 'message' => 'Escreve o detalhe do motivo.'],
            [['detalhe'], 'string', 'max' => 200],
        ];
    }

    public function attributeLabels()
    {
        return [
            'motivo' => 'Motivo da recusa',
            'detalhe' => 'Detalhe (só para Outro)',
        ];
    }

    //texto que fica gravado no pedido
    public function textoRecusa()
    {
        if ($this->motivo == 'Outro') {
            return 'Outro: ' . $this->detalhe;
        }

        return $this->motivo;
    }
}
