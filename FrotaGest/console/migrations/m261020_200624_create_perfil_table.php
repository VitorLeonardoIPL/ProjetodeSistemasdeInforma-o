<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%perfil}}`.
 */
class m261020_200624_create_perfil_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //cria a tabela perfil na BD
        $this->createTable('{{%perfil}}', [
            'id' => $this->primaryKey(),
            //chave estrangeira - utilizador a que o perfil pertence (1 para 1)
            'user_id' => $this->integer()->notNull()->unique(),
            'nome' => $this->string()->notNull(),
            'telemovel' => $this->string(),
            //serve para as contas da ocupacao por departamento
            'departamento' => $this->string(),
            //n da carta
            'n_carta' => $this->string(),
            'validade_carta' => $this->date(),
            //token para mandar notificacoes para o telemovel
            'token_push' => $this->string(),
        ], 'ENGINE=InnoDB');

        //liga o campo user_id a tabela user (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-perfil-user_id', '{{%perfil}}', 'user_id');
        $this->addForeignKey(
            'fk-perfil-user_id',
            '{{%perfil}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        //para desfazer apaga primeiro as chaves estrangeiras e os indices e so no fim a tabela
        $this->dropForeignKey('fk-perfil-user_id', '{{%perfil}}');
        $this->dropIndex('idx-perfil-user_id', '{{%perfil}}');
        $this->dropTable('{{%perfil}}');
    }
}
