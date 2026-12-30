<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%localizacao}}`.
 */
class m261020_195057_create_localizacao_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //cria a tabela localizacao na BD
        $this->createTable('{{%localizacao}}', [
            'id' => $this->primaryKey(),
            //chave estrangeira - utilizacao da viatura
            'atribuicao_id' => $this->integer()->notNull(),
            'latitude' => $this->float()->notNull(),
            'longitude' => $this->float()->notNull(),
            'data_hora' => $this->dateTime()->notNull(),
        ], 'ENGINE=InnoDB');

        //liga o campo atribuicao_id a tabela atribuicao (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-localizacao-atribuicao_id', '{{%localizacao}}', 'atribuicao_id');
        $this->addForeignKey(
            'fk-localizacao-atribuicao_id',
            '{{%localizacao}}',
            'atribuicao_id',
            '{{%atribuicao}}',
            'id'
        );
    }

    public function safeDown()
    {
        //para desfazer apaga primeiro as chaves estrangeiras e os indices e so no fim a tabela
        $this->dropForeignKey('fk-localizacao-atribuicao_id', '{{%localizacao}}');
        $this->dropIndex('idx-localizacao-atribuicao_id', '{{%localizacao}}');
        $this->dropTable('{{%localizacao}}');
    }
}
