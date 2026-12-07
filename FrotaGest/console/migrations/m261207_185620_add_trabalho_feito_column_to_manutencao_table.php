<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%manutencao}}`.
 */
class m261207_185620_add_trabalho_feito_column_to_manutencao_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //campo onde o tecnico escreve o que fez na viatura
        $this->addColumn('{{%manutencao}}', 'trabalho_feito', $this->text());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        //para desfazer apaga a coluna
        $this->dropColumn('{{%manutencao}}', 'trabalho_feito');
    }
}
