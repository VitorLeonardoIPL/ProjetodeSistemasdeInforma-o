<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%log_auditoria}}`.
 */
class m261020_200637_create_log_auditoria_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //cria a tabela log_auditoria na BD
        $this->createTable('{{%log_auditoria}}', [
            'id' => $this->primaryKey(),
            //chave estrangeira - quem fez a acao (vazio se nao havia login)
            'utilizador_id' => $this->integer(),
            //de onde veio: front, back ou app
            'canal' => $this->string()->notNull(),
            //se e auditoria ou erro
            'nivel' => $this->string()->notNull(),
            'acao' => $this->string()->notNull(),
            'tabela_afetada' => $this->string(),
            'registo_id' => $this->integer(),
            'detalhe' => $this->string(),
            'data_hora' => $this->dateTime()->notNull(),
        ], 'ENGINE=InnoDB');

        //liga o campo utilizador_id a tabela user (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-log_auditoria-utilizador_id', '{{%log_auditoria}}', 'utilizador_id');
        $this->addForeignKey(
            'fk-log_auditoria-utilizador_id',
            '{{%log_auditoria}}',
            'utilizador_id',
            '{{%user}}',
            'id'
        );
    }

    public function safeDown()
    {
        //para desfazer apaga primeiro as chaves estrangeiras e os indices e so no fim a tabela
        $this->dropForeignKey('fk-log_auditoria-utilizador_id', '{{%log_auditoria}}');
        $this->dropIndex('idx-log_auditoria-utilizador_id', '{{%log_auditoria}}');
        $this->dropTable('{{%log_auditoria}}');
    }
}
