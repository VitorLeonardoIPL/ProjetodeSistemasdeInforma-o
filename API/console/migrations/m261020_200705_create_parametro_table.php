<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%parametro}}`.
 */
class m261020_200705_create_parametro_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //cria a tabela parametro na BD
        $this->createTable('{{%parametro}}', [
            'id' => $this->primaryKey(),
            //chave estrangeira - quem alterou por ultimo (tabela user), vazio nos valores iniciais
            'atualizado_por' => $this->integer(),
            //nome do parametro (ex: antecedencia dos alertas)
            'chave' => $this->string()->notNull()->unique(),
            'valor' => $this->string()->notNull(),
            'atualizado_em' => $this->dateTime()->notNull(),
        ], 'ENGINE=InnoDB');

        //liga o campo atualizado_por a tabela user (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-parametro-atualizado_por', '{{%parametro}}', 'atualizado_por');
        $this->addForeignKey(
            'fk-parametro-atualizado_por',
            '{{%parametro}}',
            'atualizado_por',
            '{{%user}}',
            'id'
        );
    }

    public function safeDown()
    {
        //para desfazer apaga primeiro as chaves estrangeiras e os indices e so no fim a tabela
        $this->dropForeignKey('fk-parametro-atualizado_por', '{{%parametro}}');
        $this->dropIndex('idx-parametro-atualizado_por', '{{%parametro}}');
        $this->dropTable('{{%parametro}}');
    }
}
