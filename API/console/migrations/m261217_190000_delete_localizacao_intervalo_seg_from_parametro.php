<?php

use yii\db\Migration;

/**
 * Tira o parametro da localizacao, que sobrou quando a app deixou de enviar a localizacao
 */
class m261217_190000_delete_localizacao_intervalo_seg_from_parametro extends Migration
{
    public function safeUp()
    {
        $this->delete('{{%parametro}}', ['chave' => 'localizacao_intervalo_seg']);
    }

    public function safeDown()
    {
        //voltar a por o parametro como estava no inicio
        $this->insert('{{%parametro}}', [
            'chave' => 'localizacao_intervalo_seg',
            'valor' => '60',
            'atualizado_em' => date('Y-m-d H:i:s'),
        ]);
    }
}
