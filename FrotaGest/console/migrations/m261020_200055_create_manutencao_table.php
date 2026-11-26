<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%manutencao}}`.
 */
class m261020_200055_create_manutencao_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //cria a tabela manutencao na BD
        $this->createTable('{{%manutencao}}', [
            'id' => $this->primaryKey(),
            //chave estrangeira - viatura intervencionada
            'viatura_id' => $this->integer()->notNull(),
            //chave estrangeira - tecnico responsavel (tabela user), vazio ate um tecnico assumir uma manutencao gerada por um orcamento
            'tecnico_id' => $this->integer(),
            //chave estrangeira - so preenchido se nasceu de um orcamento aceite
            'orcamento_id' => $this->integer(),
            'data' => $this->date()->notNull(),
            'tipo' => $this->string()->notNull(),
            //km quando foi a oficina
            'km' => $this->integer(),
            'horas_trabalho' => $this->float(),
            'descricao' => $this->string(),
            //quando conclui a viatura fica disponivel outra vez
            'estado' => $this->string()->notNull(),
        ], 'ENGINE=InnoDB');

        //liga o campo viatura_id a tabela viatura (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-manutencao-viatura_id', '{{%manutencao}}', 'viatura_id');
        $this->addForeignKey(
            'fk-manutencao-viatura_id',
            '{{%manutencao}}',
            'viatura_id',
            '{{%viatura}}',
            'id'
        );

        //liga o campo tecnico_id a tabela user (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-manutencao-tecnico_id', '{{%manutencao}}', 'tecnico_id');
        $this->addForeignKey(
            'fk-manutencao-tecnico_id',
            '{{%manutencao}}',
            'tecnico_id',
            '{{%user}}',
            'id'
        );

        //liga o campo orcamento_id a tabela orcamento_compra (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-manutencao-orcamento_id', '{{%manutencao}}', 'orcamento_id');
        $this->addForeignKey(
            'fk-manutencao-orcamento_id',
            '{{%manutencao}}',
            'orcamento_id',
            '{{%orcamento_compra}}',
            'id'
        );
    }

    public function safeDown()
    {
        //para desfazer apaga primeiro as chaves estrangeiras e os indices e so no fim a tabela
        $this->dropForeignKey('fk-manutencao-orcamento_id', '{{%manutencao}}');
        $this->dropIndex('idx-manutencao-orcamento_id', '{{%manutencao}}');
        $this->dropForeignKey('fk-manutencao-tecnico_id', '{{%manutencao}}');
        $this->dropIndex('idx-manutencao-tecnico_id', '{{%manutencao}}');
        $this->dropForeignKey('fk-manutencao-viatura_id', '{{%manutencao}}');
        $this->dropIndex('idx-manutencao-viatura_id', '{{%manutencao}}');
        $this->dropTable('{{%manutencao}}');
    }
}
