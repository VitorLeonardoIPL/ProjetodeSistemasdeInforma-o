<?php

use yii\db\Migration;

/**
 * Handles the dropping of table `{{%peca}}`.
 */
class m261207_185620_drop_peca_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //as pecas sairam, agora o tecnico so escreve o trabalho feito
        $this->dropTable('{{%peca}}');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        //nao da para voltar atras porque os dados perdem-se
        echo "Esta migration nao se pode reverter.\n";

        return false;
    }
}
