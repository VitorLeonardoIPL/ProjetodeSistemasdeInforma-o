<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%item_orcamento}}`.
 */
class m261020_195521_create_item_orcamento_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //cria a tabela item_orcamento na BD
        $this->createTable('{{%item_orcamento}}', [
            'id' => $this->primaryKey(),
            //chave estrangeira - orcamento a que o item pertence
            'orcamento_id' => $this->integer()->notNull(),
            //tipo do item
            'tipo' => $this->string()->notNull(),
            'descricao' => $this->string()->notNull(),
            'quantidade' => $this->integer()->notNull()->defaultValue(1),
            'preco_unitario' => $this->float()->notNull(),
        ], 'ENGINE=InnoDB');

        //liga o campo orcamento_id a tabela orcamento_compra (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-item_orcamento-orcamento_id', '{{%item_orcamento}}', 'orcamento_id');
        $this->addForeignKey(
            'fk-item_orcamento-orcamento_id',
            '{{%item_orcamento}}',
            'orcamento_id',
            '{{%orcamento_compra}}',
            'id',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        //para desfazer apaga primeiro as chaves estrangeiras e os indices e so no fim a tabela
        $this->dropForeignKey('fk-item_orcamento-orcamento_id', '{{%item_orcamento}}');
        $this->dropIndex('idx-item_orcamento-orcamento_id', '{{%item_orcamento}}');
        $this->dropTable('{{%item_orcamento}}');
    }
}
