<?php

use yii\db\Migration;

//tabela favorito: as viaturas que cada user marcou com a estrela na app
class m261227_200000_create_favorito_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%favorito}}', [
            'id' => $this->primaryKey(),
            //de quem é o favorito (tabela user)
            'utilizador_id' => $this->integer()->notNull(),
            //a viatura marcada (tabela viatura)
            'viatura_id' => $this->integer()->notNull(),
        ], 'ENGINE=InnoDB');

        //o mesmo user nao pode ter a mesma viatura duas vezes
        $this->createIndex('idx-favorito-utilizador-viatura', '{{%favorito}}', ['utilizador_id', 'viatura_id'], true);
        $this->addForeignKey('fk-favorito-utilizador_id', '{{%favorito}}', 'utilizador_id', '{{%user}}', 'id');

        $this->createIndex('idx-favorito-viatura_id', '{{%favorito}}', 'viatura_id');
        $this->addForeignKey('fk-favorito-viatura_id', '{{%favorito}}', 'viatura_id', '{{%viatura}}', 'id');
    }

    public function safeDown()
    {
        //apagar a tabela apaga tambem os indices e as chaves dela
        $this->dropTable('{{%favorito}}');
    }
}
