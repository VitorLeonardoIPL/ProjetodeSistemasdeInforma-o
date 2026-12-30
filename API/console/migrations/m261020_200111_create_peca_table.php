<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%peca}}`.
 */
class m261020_200111_create_peca_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //cria a tabela peca na BD
        $this->createTable('{{%peca}}', [
            'id' => $this->primaryKey(),
            //chave estrangeira - manutencao em que foi usada
            'manutencao_id' => $this->integer()->notNull(),
            'descricao' => $this->string()->notNull(),
            'quantidade' => $this->integer()->notNull()->defaultValue(1),
            'custo' => $this->float()->notNull(),
            'fotografia' => $this->string(),
        ], 'ENGINE=InnoDB');

        //liga o campo manutencao_id a tabela manutencao (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-peca-manutencao_id', '{{%peca}}', 'manutencao_id');
        $this->addForeignKey(
            'fk-peca-manutencao_id',
            '{{%peca}}',
            'manutencao_id',
            '{{%manutencao}}',
            'id',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        //para desfazer apaga primeiro as chaves estrangeiras e os indices e so no fim a tabela
        $this->dropForeignKey('fk-peca-manutencao_id', '{{%peca}}');
        $this->dropIndex('idx-peca-manutencao_id', '{{%peca}}');
        $this->dropTable('{{%peca}}');
    }
}
