<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%checklist}}`.
 */
class m261020_195003_create_checklist_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //cria a tabela checklist na BD
        $this->createTable('{{%checklist}}', [
            'id' => $this->primaryKey(),
            //chave estrangeira - atribuicao a que pertence
            'atribuicao_id' => $this->integer()->notNull(),
            //check-in ou check-out
            'tipo' => $this->string()->notNull(),
            //km na altura
            'km' => $this->integer()->notNull(),
            'data_hora' => $this->dateTime()->notNull(),
            //como estava a viatura
            'estado_geral' => $this->string()->notNull(),
            //se os documentos estavam no carro
            'docs_a_bordo' => $this->boolean()->notNull()->defaultValue(0),
            'observacoes' => $this->string(),
        ], 'ENGINE=InnoDB');

        //liga o campo atribuicao_id a tabela atribuicao (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-checklist-atribuicao_id', '{{%checklist}}', 'atribuicao_id');
        $this->addForeignKey(
            'fk-checklist-atribuicao_id',
            '{{%checklist}}',
            'atribuicao_id',
            '{{%atribuicao}}',
            'id'
        );
    }

    public function safeDown()
    {
        //para desfazer apaga primeiro as chaves estrangeiras e os indices e so no fim a tabela
        $this->dropForeignKey('fk-checklist-atribuicao_id', '{{%checklist}}');
        $this->dropIndex('idx-checklist-atribuicao_id', '{{%checklist}}');
        $this->dropTable('{{%checklist}}');
    }
}
