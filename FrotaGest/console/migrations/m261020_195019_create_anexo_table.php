<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%anexo}}`.
 */
class m261020_195019_create_anexo_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //cria a tabela anexo na BD
        $this->createTable('{{%anexo}}', [
            'id' => $this->primaryKey(),
            //chave estrangeira - viatura a que o ficheiro pertence
            'viatura_id' => $this->integer()->notNull(),
            //chave estrangeira - so preenchido nas fotografias das checklists
            'checklist_id' => $this->integer(),
            //se e foto ou documento
            'categoria' => $this->string()->notNull(),
            //lado da foto ou tipo de documento
            'tipo' => $this->string()->notNull(),
            //onde esta o ficheiro
            'ficheiro' => $this->string()->notNull(),
            //validade, so nos documentos
            'data_validade' => $this->date(),
            //fica a 1 se o coordenador marcar um dano
            'risco' => $this->boolean()->notNull()->defaultValue(0),
            'data_registo' => $this->dateTime()->notNull(),
        ], 'ENGINE=InnoDB');

        //liga o campo viatura_id a tabela viatura (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-anexo-viatura_id', '{{%anexo}}', 'viatura_id');
        $this->addForeignKey(
            'fk-anexo-viatura_id',
            '{{%anexo}}',
            'viatura_id',
            '{{%viatura}}',
            'id'
        );

        //liga o campo checklist_id a tabela checklist (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-anexo-checklist_id', '{{%anexo}}', 'checklist_id');
        $this->addForeignKey(
            'fk-anexo-checklist_id',
            '{{%anexo}}',
            'checklist_id',
            '{{%checklist}}',
            'id'
        );
    }

    public function safeDown()
    {
        //para desfazer apaga primeiro as chaves estrangeiras e os indices e so no fim a tabela
        $this->dropForeignKey('fk-anexo-checklist_id', '{{%anexo}}');
        $this->dropIndex('idx-anexo-checklist_id', '{{%anexo}}');
        $this->dropForeignKey('fk-anexo-viatura_id', '{{%anexo}}');
        $this->dropIndex('idx-anexo-viatura_id', '{{%anexo}}');
        $this->dropTable('{{%anexo}}');
    }
}
