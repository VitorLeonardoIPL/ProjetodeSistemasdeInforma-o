<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%alerta}}`.
 */
class m261020_195135_create_alerta_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //cria a tabela alerta na BD
        $this->createTable('{{%alerta}}', [
            'id' => $this->primaryKey(),
            //chave estrangeira - viatura a que o alerta se refere
            'viatura_id' => $this->integer()->notNull(),
            //tipo de alerta
            'tipo' => $this->string()->notNull(),
            'descricao' => $this->string(),
            //quando e que expira
            'data_limite' => $this->date(),
            //quando o alerta foi criado
            'data_geracao' => $this->dateTime()->notNull(),
            //ativo ou resolvido
            'estado' => $this->string()->notNull(),
        ], 'ENGINE=InnoDB');

        //liga o campo viatura_id a tabela viatura (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-alerta-viatura_id', '{{%alerta}}', 'viatura_id');
        $this->addForeignKey(
            'fk-alerta-viatura_id',
            '{{%alerta}}',
            'viatura_id',
            '{{%viatura}}',
            'id'
        );
    }

    public function safeDown()
    {
        //para desfazer apaga primeiro as chaves estrangeiras e os indices e so no fim a tabela
        $this->dropForeignKey('fk-alerta-viatura_id', '{{%alerta}}');
        $this->dropIndex('idx-alerta-viatura_id', '{{%alerta}}');
        $this->dropTable('{{%alerta}}');
    }
}
