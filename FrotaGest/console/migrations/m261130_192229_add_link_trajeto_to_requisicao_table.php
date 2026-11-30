<?php

use yii\db\Migration;

class m261130_192229_add_link_trajeto_to_requisicao_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //ligacao do trajeto no google maps, text porque o link pode ser grande
        $this->addColumn('{{%requisicao}}', 'link_trajeto', $this->text());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%requisicao}}', 'link_trajeto');
    }
}
