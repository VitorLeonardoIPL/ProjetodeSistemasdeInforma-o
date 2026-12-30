<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%condutor}}`.
 */
class m261020_194635_create_condutor_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //cria a tabela condutor na BD
        $this->createTable('{{%condutor}}', [
            'id' => $this->primaryKey(),
            'nome' => $this->string()->notNull(),
            //n da carta
            'n_carta' => $this->string()->notNull(),
            //validade da carta, se estiver expirada nao se atribui
            'validade_carta' => $this->date()->notNull(),
            'telefone' => $this->string(),
            //1 = ativo, 0 = removido
            'ativo' => $this->boolean()->notNull()->defaultValue(1),
        ], 'ENGINE=InnoDB');
    }

    public function safeDown()
    {
        //para desfazer apaga a tabela
        $this->dropTable('{{%condutor}}');
    }
}
