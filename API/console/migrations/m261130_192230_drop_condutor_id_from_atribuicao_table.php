<?php

use yii\db\Migration;

class m261130_192230_drop_condutor_id_from_atribuicao_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //o condutor e quem fez o pedido, por isso ja nao se guarda aqui
        $this->dropForeignKey('fk-atribuicao-condutor_id', '{{%atribuicao}}');
        $this->dropIndex('idx-atribuicao-condutor_id', '{{%atribuicao}}');
        $this->dropColumn('{{%atribuicao}}', 'condutor_id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        //nao da para voltar atras porque os dados perdem-se
        echo "Esta migration nao se pode reverter.\n";

        return false;
    }
}
