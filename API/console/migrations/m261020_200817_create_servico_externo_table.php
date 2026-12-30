<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%servico_externo}}`.
 */
class m261020_200817_create_servico_externo_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //cria a tabela servico_externo na BD
        $this->createTable('{{%servico_externo}}', [
            'id' => $this->primaryKey(),
            //chave estrangeira - quem alterou por ultimo (tabela user), vazio nos valores iniciais
            'atualizado_por' => $this->integer(),
            //qual e o servico (Google Calendar ou Firebase)
            'nome' => $this->string()->notNull(),
            'credenciais' => $this->string(),
            'ativo' => $this->boolean()->notNull()->defaultValue(0),
            'atualizado_em' => $this->dateTime()->notNull(),
        ], 'ENGINE=InnoDB');

        //liga o campo atualizado_por a tabela user (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-servico_externo-atualizado_por', '{{%servico_externo}}', 'atualizado_por');
        $this->addForeignKey(
            'fk-servico_externo-atualizado_por',
            '{{%servico_externo}}',
            'atualizado_por',
            '{{%user}}',
            'id'
        );
    }

    public function safeDown()
    {
        //para desfazer apaga primeiro as chaves estrangeiras e os indices e so no fim a tabela
        $this->dropForeignKey('fk-servico_externo-atualizado_por', '{{%servico_externo}}');
        $this->dropIndex('idx-servico_externo-atualizado_por', '{{%servico_externo}}');
        $this->dropTable('{{%servico_externo}}');
    }
}
