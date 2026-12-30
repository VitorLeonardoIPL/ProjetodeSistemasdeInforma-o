<?php

use yii\db\Migration;

class m261130_192230_drop_tabelas_fora_do_ambito extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //primeiro tirar a ligacao da manutencao aos orcamentos
        $this->dropForeignKey('fk-manutencao-orcamento_id', '{{%manutencao}}');
        $this->dropIndex('idx-manutencao-orcamento_id', '{{%manutencao}}');
        $this->dropColumn('{{%manutencao}}', 'orcamento_id');

        //apagar as tabelas que sairam, primeiro as que dependem de outras
        $this->dropTable('{{%item_orcamento}}');
        $this->dropTable('{{%necessidade_manutencao}}');
        $this->dropTable('{{%orcamento_compra}}');
        $this->dropTable('{{%localizacao}}');
        $this->dropTable('{{%ausencia_condutor}}');

        //campos que ja nao se usam
        $this->dropColumn('{{%anexo}}', 'risco');
        $this->dropColumn('{{%perfil}}', 'token_push');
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
