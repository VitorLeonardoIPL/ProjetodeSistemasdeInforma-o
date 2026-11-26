<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%fatura_combustivel}}`.
 */
class m261020_195041_create_fatura_combustivel_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //cria a tabela fatura_combustivel na BD
        $this->createTable('{{%fatura_combustivel}}', [
            'id' => $this->primaryKey(),
            //chave estrangeira - utilizacao da viatura
            'atribuicao_id' => $this->integer()->notNull(),
            //ficheiro da fatura (pdf ou imagem)
            'fotografia' => $this->string()->notNull(),
            //da para corrigir manualmente
            'litros' => $this->float(),
            //da para corrigir manualmente
            'valor' => $this->float(),
            'data_registo' => $this->dateTime()->notNull(),
        ], 'ENGINE=InnoDB');

        //liga o campo atribuicao_id a tabela atribuicao (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-fatura_combustivel-atribuicao_id', '{{%fatura_combustivel}}', 'atribuicao_id');
        $this->addForeignKey(
            'fk-fatura_combustivel-atribuicao_id',
            '{{%fatura_combustivel}}',
            'atribuicao_id',
            '{{%atribuicao}}',
            'id'
        );
    }

    public function safeDown()
    {
        //para desfazer apaga primeiro as chaves estrangeiras e os indices e so no fim a tabela
        $this->dropForeignKey('fk-fatura_combustivel-atribuicao_id', '{{%fatura_combustivel}}');
        $this->dropIndex('idx-fatura_combustivel-atribuicao_id', '{{%fatura_combustivel}}');
        $this->dropTable('{{%fatura_combustivel}}');
    }
}
