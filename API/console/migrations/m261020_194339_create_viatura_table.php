<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%viatura}}`.
 */
class m261020_194339_create_viatura_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //cria a tabela viatura na BD
        $this->createTable('{{%viatura}}', [
            'id' => $this->primaryKey(),
            //chave estrangeira - categoria da viatura
            'categoria_id' => $this->integer()->notNull(),
            //matricula tem de ser unica
            'matricula' => $this->string()->notNull()->unique(),
            'marca' => $this->string()->notNull(),
            'modelo' => $this->string()->notNull(),
            //tipo de combustivel
            'combustivel' => $this->string()->notNull(),
            //caracteristicas da viatura, texto a vontade
            'caracteristicas' => $this->text(),
            //onde esta a foto
            'foto' => $this->string(),
            //codigo QR para a app ler
            'qr_code' => $this->string(),
            //estado da viatura
            'estado' => $this->string()->notNull()->defaultValue('disponivel'),
            //km que a viatura tem
            'km_atual' => $this->integer()->notNull()->defaultValue(0),
        ], 'ENGINE=InnoDB');

        //liga o campo categoria_id a tabela categoria (primeiro o indice e depois a chave estrangeira)
        $this->createIndex('idx-viatura-categoria_id', '{{%viatura}}', 'categoria_id');
        $this->addForeignKey(
            'fk-viatura-categoria_id',
            '{{%viatura}}',
            'categoria_id',
            '{{%categoria}}',
            'id'
        );
    }

    public function safeDown()
    {
        //para desfazer apaga primeiro as chaves estrangeiras e os indices e so no fim a tabela
        $this->dropForeignKey('fk-viatura-categoria_id', '{{%viatura}}');
        $this->dropIndex('idx-viatura-categoria_id', '{{%viatura}}');
        $this->dropTable('{{%viatura}}');
    }
}
