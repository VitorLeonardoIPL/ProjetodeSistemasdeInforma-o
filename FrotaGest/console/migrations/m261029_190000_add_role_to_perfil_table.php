<?php

use yii\db\Migration;

/**
 * Handles adding column `role` to table `{{%perfil}}`.
 */
class m261029_190000_add_role_to_perfil_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //coluna para o role do user
        //(foi retirada depois, o role vem do RBAC)
        $this->addColumn('{{%perfil}}', 'role', $this->string(64)->null());
    }

    public function safeDown()
    {
        $this->dropColumn('{{%perfil}}', 'role');
    }
}
