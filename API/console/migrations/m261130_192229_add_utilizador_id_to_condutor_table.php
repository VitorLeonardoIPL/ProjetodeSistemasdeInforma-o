<?php

use yii\db\Migration;

class m261130_192229_add_utilizador_id_to_condutor_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //conta do colaborador a que o condutor pertence (os que ja existem ficam vazios)
        $this->addColumn('{{%condutor}}', 'utilizador_id', $this->integer());

        //primeiro o indice e depois a chave estrangeira
        $this->createIndex('idx-condutor-utilizador_id', '{{%condutor}}', 'utilizador_id');
        $this->addForeignKey(
            'fk-condutor-utilizador_id',
            '{{%condutor}}',
            'utilizador_id',
            '{{%user}}',
            'id'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-condutor-utilizador_id', '{{%condutor}}');
        $this->dropIndex('idx-condutor-utilizador_id', '{{%condutor}}');
        $this->dropColumn('{{%condutor}}', 'utilizador_id');
    }
}
