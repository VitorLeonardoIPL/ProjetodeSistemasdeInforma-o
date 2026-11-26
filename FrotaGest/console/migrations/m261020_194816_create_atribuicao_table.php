<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%atribuicao}}`.
 */
class m261020_194816_create_atribuicao_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //cria a tabela atribuicao na BD
        $this->createTable('{{%atribuicao}}', [
            'id' => $this->primaryKey(),
            //chave estrangeira - pedido aprovado
            'requisicao_id' => $this->integer()->notNull(),
            //chave estrangeira - viatura atribuida
            'viatura_id' => $this->integer()->notNull(),
            //chave estrangeira - condutor atribuido
            'condutor_id' => $this->integer()->notNull(),
            //chave estrangeira - coordenador que aprovou (tabela user)
            'aprovada_por' => $this->integer()->notNull(),
            'data_atribuicao' => $this->dateTime()->notNull(),
        ], 'ENGINE=InnoDB');

        //liga o campo requisicao_id a tabela requisicao (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-atribuicao-requisicao_id', '{{%atribuicao}}', 'requisicao_id');
        $this->addForeignKey(
            'fk-atribuicao-requisicao_id',
            '{{%atribuicao}}',
            'requisicao_id',
            '{{%requisicao}}',
            'id'
        );

        //liga o campo viatura_id a tabela viatura (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-atribuicao-viatura_id', '{{%atribuicao}}', 'viatura_id');
        $this->addForeignKey(
            'fk-atribuicao-viatura_id',
            '{{%atribuicao}}',
            'viatura_id',
            '{{%viatura}}',
            'id'
        );

        //liga o campo condutor_id a tabela condutor (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-atribuicao-condutor_id', '{{%atribuicao}}', 'condutor_id');
        $this->addForeignKey(
            'fk-atribuicao-condutor_id',
            '{{%atribuicao}}',
            'condutor_id',
            '{{%condutor}}',
            'id'
        );

        //liga o campo aprovada_por a tabela user (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-atribuicao-aprovada_por', '{{%atribuicao}}', 'aprovada_por');
        $this->addForeignKey(
            'fk-atribuicao-aprovada_por',
            '{{%atribuicao}}',
            'aprovada_por',
            '{{%user}}',
            'id'
        );
    }

    public function safeDown()
    {
        //para desfazer apaga primeiro as chaves estrangeiras e os indices e so no fim a tabela
        $this->dropForeignKey('fk-atribuicao-aprovada_por', '{{%atribuicao}}');
        $this->dropIndex('idx-atribuicao-aprovada_por', '{{%atribuicao}}');
        $this->dropForeignKey('fk-atribuicao-condutor_id', '{{%atribuicao}}');
        $this->dropIndex('idx-atribuicao-condutor_id', '{{%atribuicao}}');
        $this->dropForeignKey('fk-atribuicao-viatura_id', '{{%atribuicao}}');
        $this->dropIndex('idx-atribuicao-viatura_id', '{{%atribuicao}}');
        $this->dropForeignKey('fk-atribuicao-requisicao_id', '{{%atribuicao}}');
        $this->dropIndex('idx-atribuicao-requisicao_id', '{{%atribuicao}}');
        $this->dropTable('{{%atribuicao}}');
    }
}
