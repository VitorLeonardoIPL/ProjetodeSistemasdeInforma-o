<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%ausencia_condutor}}`.
 */
class m261020_194711_create_ausencia_condutor_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //cria a tabela ausencia_condutor na BD
        $this->createTable('{{%ausencia_condutor}}', [
            'id' => $this->primaryKey(),
            //chave estrangeira - condutor ausente
            'condutor_id' => $this->integer()->notNull(),
            'data_inicio' => $this->date()->notNull(),
            'data_fim' => $this->date()->notNull(),
            //motivo, ferias, baixa, etc
            'motivo' => $this->string(),
        ], 'ENGINE=InnoDB');

        //liga o campo condutor_id a tabela condutor (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-ausencia_condutor-condutor_id', '{{%ausencia_condutor}}', 'condutor_id');
        $this->addForeignKey(
            'fk-ausencia_condutor-condutor_id',
            '{{%ausencia_condutor}}',
            'condutor_id',
            '{{%condutor}}',
            'id',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        //para desfazer apaga primeiro as chaves estrangeiras e os indices e so no fim a tabela
        $this->dropForeignKey('fk-ausencia_condutor-condutor_id', '{{%ausencia_condutor}}');
        $this->dropIndex('idx-ausencia_condutor-condutor_id', '{{%ausencia_condutor}}');
        $this->dropTable('{{%ausencia_condutor}}');
    }
}
