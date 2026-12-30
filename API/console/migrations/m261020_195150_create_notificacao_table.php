<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%notificacao}}`.
 */
class m261020_195150_create_notificacao_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //cria a tabela notificacao na BD
        $this->createTable('{{%notificacao}}', [
            'id' => $this->primaryKey(),
            //chave estrangeira - destinatario (tabela user)
            'utilizador_id' => $this->integer()->notNull(),
            //chave estrangeira - preenchido se vem de uma requisicao
            'requisicao_id' => $this->integer(),
            //chave estrangeira - preenchido se vem de um alerta
            'alerta_id' => $this->integer(),
            'tipo' => $this->string()->notNull(),
            'titulo' => $this->string()->notNull(),
            'mensagem' => $this->string(),
            //0 = nao lida, 1 = lida
            'lida' => $this->boolean()->notNull()->defaultValue(0),
            'data_envio' => $this->dateTime()->notNull(),
        ], 'ENGINE=InnoDB');

        //liga o campo utilizador_id a tabela user (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-notificacao-utilizador_id', '{{%notificacao}}', 'utilizador_id');
        $this->addForeignKey(
            'fk-notificacao-utilizador_id',
            '{{%notificacao}}',
            'utilizador_id',
            '{{%user}}',
            'id'
        );

        //liga o campo requisicao_id a tabela requisicao (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-notificacao-requisicao_id', '{{%notificacao}}', 'requisicao_id');
        $this->addForeignKey(
            'fk-notificacao-requisicao_id',
            '{{%notificacao}}',
            'requisicao_id',
            '{{%requisicao}}',
            'id'
        );

        //liga o campo alerta_id a tabela alerta (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-notificacao-alerta_id', '{{%notificacao}}', 'alerta_id');
        $this->addForeignKey(
            'fk-notificacao-alerta_id',
            '{{%notificacao}}',
            'alerta_id',
            '{{%alerta}}',
            'id'
        );
    }

    public function safeDown()
    {
        //para desfazer apaga primeiro as chaves estrangeiras e os indices e so no fim a tabela
        $this->dropForeignKey('fk-notificacao-alerta_id', '{{%notificacao}}');
        $this->dropIndex('idx-notificacao-alerta_id', '{{%notificacao}}');
        $this->dropForeignKey('fk-notificacao-requisicao_id', '{{%notificacao}}');
        $this->dropIndex('idx-notificacao-requisicao_id', '{{%notificacao}}');
        $this->dropForeignKey('fk-notificacao-utilizador_id', '{{%notificacao}}');
        $this->dropIndex('idx-notificacao-utilizador_id', '{{%notificacao}}');
        $this->dropTable('{{%notificacao}}');
    }
}
