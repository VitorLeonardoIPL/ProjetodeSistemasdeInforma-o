<?php

use yii\db\Migration;

class m261130_194545_drop_carta_from_condutor_perfil extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //tirar os campos da carta de conducao
        $this->dropColumn('{{%condutor}}', 'n_carta');
        $this->dropColumn('{{%condutor}}', 'validade_carta');
        $this->dropColumn('{{%perfil}}', 'n_carta');
        $this->dropColumn('{{%perfil}}', 'validade_carta');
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
