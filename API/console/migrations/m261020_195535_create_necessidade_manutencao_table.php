<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%necessidade_manutencao}}`.
 */
class m261020_195535_create_necessidade_manutencao_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //cria a tabela necessidade_manutencao na BD
        $this->createTable('{{%necessidade_manutencao}}', [
            'id' => $this->primaryKey(),
            //chave estrangeira - viatura
            'viatura_id' => $this->integer()->notNull(),
            //chave estrangeira - so preenchido quando e agrupada num orcamento
            'orcamento_id' => $this->integer(),
            //chave estrangeira - coordenador ou tecnico (tabela user)
            'registada_por' => $this->integer()->notNull(),
            //o que e preciso fazer
            'tipo' => $this->string()->notNull(),
            'descricao' => $this->string(),
            'data' => $this->date()->notNull(),
        ], 'ENGINE=InnoDB');

        //liga o campo viatura_id a tabela viatura (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-necessidade_manutencao-viatura_id', '{{%necessidade_manutencao}}', 'viatura_id');
        $this->addForeignKey(
            'fk-necessidade_manutencao-viatura_id',
            '{{%necessidade_manutencao}}',
            'viatura_id',
            '{{%viatura}}',
            'id'
        );

        //liga o campo orcamento_id a tabela orcamento_compra (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-necessidade_manutencao-orcamento_id', '{{%necessidade_manutencao}}', 'orcamento_id');
        $this->addForeignKey(
            'fk-necessidade_manutencao-orcamento_id',
            '{{%necessidade_manutencao}}',
            'orcamento_id',
            '{{%orcamento_compra}}',
            'id'
        );

        //liga o campo registada_por a tabela user (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-necessidade_manutencao-registada_por', '{{%necessidade_manutencao}}', 'registada_por');
        $this->addForeignKey(
            'fk-necessidade_manutencao-registada_por',
            '{{%necessidade_manutencao}}',
            'registada_por',
            '{{%user}}',
            'id'
        );
    }

    public function safeDown()
    {
        //para desfazer apaga primeiro as chaves estrangeiras e os indices e so no fim a tabela
        $this->dropForeignKey('fk-necessidade_manutencao-registada_por', '{{%necessidade_manutencao}}');
        $this->dropIndex('idx-necessidade_manutencao-registada_por', '{{%necessidade_manutencao}}');
        $this->dropForeignKey('fk-necessidade_manutencao-orcamento_id', '{{%necessidade_manutencao}}');
        $this->dropIndex('idx-necessidade_manutencao-orcamento_id', '{{%necessidade_manutencao}}');
        $this->dropForeignKey('fk-necessidade_manutencao-viatura_id', '{{%necessidade_manutencao}}');
        $this->dropIndex('idx-necessidade_manutencao-viatura_id', '{{%necessidade_manutencao}}');
        $this->dropTable('{{%necessidade_manutencao}}');
    }
}
