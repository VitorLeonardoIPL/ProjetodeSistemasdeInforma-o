<?php

namespace backend\models;

use common\models\servico_externo;
use Yii;
use yii\base\Model;

/**
 * Formulario para carregar o ficheiro de credenciais do Google Calendar (nao tem tabela propria)
 */
//o ficheiro e a chave JSON da conta de servico que se descarrega da Google Cloud Console
//a chave fica na pasta runtime do backend (nao e publica nem vai para o git) e na tabela fica so o caminho
class CalendarForm extends Model
{
    //ficheiro escolhido no formulario
    public $ficheiro;

    public function rules()
    {
        return [
            [['ficheiro'], 'file', 'skipOnEmpty' => false, 'extensions' => 'json', 'maxSize' => 20 * 1024,
                'uploadRequired' => 'Escolhe o ficheiro JSON das credenciais.'],
            [['ficheiro'], 'validarConteudo'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'ficheiro' => 'Ficheiro de credenciais (JSON)',
        ];
    }

    //ver se o JSON e mesmo de uma conta de servico da Google
    public function validarConteudo($atributo)
    {
        $conta = json_decode(file_get_contents($this->ficheiro->tempName), true);

        if (!is_array($conta) || ($conta['type'] ?? null) !== 'service_account' || empty($conta['client_email']) || empty($conta['private_key'])) {
            $this->addError($atributo, 'O ficheiro não é de uma conta de serviço da Google.');
        }
    }

    //guardar o ficheiro na pasta runtime e o caminho na tabela servico_externo
    public function guardar()
    {
        $pasta = Yii::getAlias('@backend/runtime/') . servico_externo::PASTA_CREDENCIAIS;
        if (!is_dir($pasta)) {
            mkdir($pasta, 0775, true);
        }
        $caminho = servico_externo::PASTA_CREDENCIAIS . '/google-calendar.json';
        $this->ficheiro->saveAs(Yii::getAlias('@backend/runtime/') . $caminho);

        //se ainda nao ha linha para este servico cria-se
        $servico = servico_externo::findOne(['nome' => servico_externo::NOME_CALENDAR]);
        if ($servico === null) {
            $servico = new servico_externo();
            $servico->nome = servico_externo::NOME_CALENDAR;
        }
        $servico->credenciais = $caminho;
        //credenciais novas, ainda ninguem testou a ligacao
        $servico->ativo = 0;
        $servico->atualizado_por = Yii::$app->user->id;
        $servico->atualizado_em = date('Y-m-d H:i:s');

        return $servico->save();
    }
}
