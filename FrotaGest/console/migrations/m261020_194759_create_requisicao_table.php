<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%requisicao}}`.
 */
class m261020_194759_create_requisicao_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //cria a tabela requisicao na BD
        $this->createTable('{{%requisicao}}', [
            'id' => $this->primaryKey(),
            //chave estrangeira - colaborador que fez o pedido (tabela user)
            'utilizador_id' => $this->integer()->notNull(),
            //chave estrangeira - categoria de viatura pretendida
            'categoria_id' => $this->integer()->notNull(),
            'data_inicio' => $this->date()->notNull(),
            'data_fim' => $this->date()->notNull(),
            //nao e obrigatorio
            'destino' => $this->string(),
            'motivo' => $this->string()->notNull(),
            //estados do pedido: pendente, aprovada, recusada, em curso, concluida, cancelada
            'estado' => $this->string()->notNull()->defaultValue('pendente'),
            //so quando o pedido e recusado
            'motivo_recusa' => $this->string(),
            //data em que foi feito o pedido
            'data_pedido' => $this->dateTime()->notNull(),
        ], 'ENGINE=InnoDB');

        //liga o campo utilizador_id a tabela user (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-requisicao-utilizador_id', '{{%requisicao}}', 'utilizador_id');
        $this->addForeignKey(
            'fk-requisicao-utilizador_id',
            '{{%requisicao}}',
            'utilizador_id',
            '{{%user}}',
            'id'
        );

        //liga o campo categoria_id a tabela categoria (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-requisicao-categoria_id', '{{%requisicao}}', 'categoria_id');
        $this->addForeignKey(
            'fk-requisicao-categoria_id',
            '{{%requisicao}}',
            'categoria_id',
            '{{%categoria}}',
            'id'
        );
    }

    public function safeDown()
    {
        //para desfazer apaga primeiro as chaves estrangeiras e os indices e so no fim a tabela
        $this->dropForeignKey('fk-requisicao-categoria_id', '{{%requisicao}}');
        $this->dropIndex('idx-requisicao-categoria_id', '{{%requisicao}}');
        $this->dropForeignKey('fk-requisicao-utilizador_id', '{{%requisicao}}');
        $this->dropIndex('idx-requisicao-utilizador_id', '{{%requisicao}}');
        $this->dropTable('{{%requisicao}}');
    }
}
