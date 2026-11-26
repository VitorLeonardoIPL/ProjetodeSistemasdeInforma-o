<?php

use yii\db\Migration;

/**
 * Handles dropping column `role` from table `{{%perfil}}`.
 */
class m261126_100000_drop_role_from_perfil_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //tiro a coluna porque o role ja esta no RBAC
        $this->dropColumn('{{%perfil}}', 'role');
    }

    public function safeDown()
    {
        $this->addColumn('{{%perfil}}', 'role', $this->string(64)->null());
    }
}
