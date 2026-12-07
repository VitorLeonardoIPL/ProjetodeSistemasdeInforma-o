<?php

use yii\db\Migration;

/**
 * Colunas para ligar as reservas ao Google Calendar.
 */
class m261207_200000_add_google_calendar_columns extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        //id do calendario Google de cada viatura
        $this->addColumn('{{%viatura}}', 'calendar_id', $this->string());
        //id do evento criado, vazio quer dizer que ainda nao foi enviado
        $this->addColumn('{{%atribuicao}}', 'evento_id', $this->string(64));

        //calendarios que ja foram criados, por matricula
        $calendarios = [
            '07-SO-68' => '2d3d36d55c63fbb4f22f4796a59a4a61b486cc8b95c8d3e6089eaf657e38633c@group.calendar.google.com',
            '10-GV-74' => '73cfe21160d67242cf24342f39f1f60df1602fd2f70739b7354327e1e7b0153d@group.calendar.google.com',
            '19-30-VV' => '52006c96a0ce71e3b0ccbd426ea7af4e72ab41fea229241b8182420994b150c9@group.calendar.google.com',
            '78-DE-68' => 'd1b06e719b7a17e0f70dffe7ff97cbfe3b55d1b64924d43cf8385c00b0ecfd8e@group.calendar.google.com',
            '80-DE-87' => '453e0f7c3ebb8c84f80f295d50e4b770ed7f8f063300cdbf14e0701cbb065bd8@group.calendar.google.com',
        ];
        foreach ($calendarios as $matricula => $calendarId) {
            $this->update('{{%viatura}}', ['calendar_id' => $calendarId], ['matricula' => $matricula]);
        }
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        //para desfazer apaga as colunas
        $this->dropColumn('{{%atribuicao}}', 'evento_id');
        $this->dropColumn('{{%viatura}}', 'calendar_id');
    }
}
