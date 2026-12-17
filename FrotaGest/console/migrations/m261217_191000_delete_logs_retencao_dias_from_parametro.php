<?php

use yii\db\Migration;

/**
 * Tira o parametro da retencao dos logs, os logs nao se apagam
 */
class m261217_191000_delete_logs_retencao_dias_from_parametro extends Migration
{
    public function safeUp()
    {
        $this->delete('{{%parametro}}', ['chave' => 'logs_retencao_dias']);
    }

    public function safeDown()
    {
        //voltar a por o parametro como estava no inicio
        $this->insert('{{%parametro}}', [
            'chave' => 'logs_retencao_dias',
            'valor' => '90',
            'atualizado_em' => date('Y-m-d H:i:s'),
        ]);
    }
}
