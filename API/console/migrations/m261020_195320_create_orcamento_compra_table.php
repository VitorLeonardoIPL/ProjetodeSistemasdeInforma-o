<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%orcamento_compra}}`.
 */
class m261020_195320_create_orcamento_compra_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //cria a tabela orcamento_compra na BD
        $this->createTable('{{%orcamento_compra}}', [
            'id' => $this->primaryKey(),
            //chave estrangeira - viatura
            'viatura_id' => $this->integer()->notNull(),
            //chave estrangeira - coordenador que o montou (tabela user)
            'criado_por' => $this->integer()->notNull(),
            //fornecedor de fora
            'fornecedor' => $this->string()->notNull(),
            //estado do orcamento
            'estado' => $this->string()->notNull()->defaultValue('rascunho'),
            'data' => $this->date()->notNull(),
        ], 'ENGINE=InnoDB');

        //liga o campo viatura_id a tabela viatura (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-orcamento_compra-viatura_id', '{{%orcamento_compra}}', 'viatura_id');
        $this->addForeignKey(
            'fk-orcamento_compra-viatura_id',
            '{{%orcamento_compra}}',
            'viatura_id',
            '{{%viatura}}',
            'id'
        );

        //liga o campo criado_por a tabela user (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-orcamento_compra-criado_por', '{{%orcamento_compra}}', 'criado_por');
        $this->addForeignKey(
            'fk-orcamento_compra-criado_por',
            '{{%orcamento_compra}}',
            'criado_por',
            '{{%user}}',
            'id'
        );
    }

    public function safeDown()
    {
        //para desfazer apaga primeiro as chaves estrangeiras e os indices e so no fim a tabela
        $this->dropForeignKey('fk-orcamento_compra-criado_por', '{{%orcamento_compra}}');
        $this->dropIndex('idx-orcamento_compra-criado_por', '{{%orcamento_compra}}');
        $this->dropForeignKey('fk-orcamento_compra-viatura_id', '{{%orcamento_compra}}');
        $this->dropIndex('idx-orcamento_compra-viatura_id', '{{%orcamento_compra}}');
        $this->dropTable('{{%orcamento_compra}}');
    }
}
