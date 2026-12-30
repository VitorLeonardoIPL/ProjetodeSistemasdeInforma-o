<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%categoria}}`.
 */
class m261020_194049_create_categoria_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //cria a tabela categoria na BD
        $this->createTable('{{%categoria}}', [
            'id' => $this->primaryKey(),
            //nome da categoria, por ex ligeiro
            'nome' => $this->string()->notNull(),
            //descricao (nao e obrigatoria)
            'descricao' => $this->string(),
        ], 'ENGINE=InnoDB');
    }

    public function safeDown()
    {
        //para desfazer apaga a tabela
        $this->dropTable('{{%categoria}}');
    }
}
