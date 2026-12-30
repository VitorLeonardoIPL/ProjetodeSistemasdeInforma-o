<?php

namespace common\mosquitto;

use Yii;

/**
 * Publicar mensagens no Mosquitto (UC de SIS, PDF 9)
 * E um trait para a funcao estar escrita uma so vez e servir os models viatura, requisicao e notificacao
 */
trait PublicaNoMosquitto
{
    //$canal e o topico que a app subscreve, $msg e o texto em JSON
    public static function FazPublishNoMosquitto($canal, $msg)
    {
        $server = Yii::$app->params['mosquitto.server'];
        $port = Yii::$app->params['mosquitto.port'];
        $username = Yii::$app->params['mosquitto.username'];
        $password = Yii::$app->params['mosquitto.password'];
        $client_id = 'frotagest-' . uniqid(); //tem de ser unico

        //se o Mosquitto estiver desligado os dados ficam gravados na mesma, so nao ha aviso
        //(sem este teste o phpMQTT dava erro e ficava ate 60 segundos a espera)
        $teste = @fsockopen($server, $port, $errno, $errstr, 1);
        if (!$teste) {
            Yii::warning("Mosquitto desligado, ficou por publicar em $canal", 'mosquitto');
            return;
        }
        fclose($teste);

        //o try apanha os erros do phpMQTT (ex: o Mosquitto fecha a ligacao sem responder), o site nunca para por causa disto
        try {
            $mqtt = new phpMQTT($server, $port, $client_id);

            if ($mqtt->connect(true, null, $username, $password)) {
                $mqtt->publish($canal, $msg, 0);
                $mqtt->close();
            } else {
                Yii::warning("Sem ligacao ao Mosquitto, ficou por publicar em $canal", 'mosquitto');
            }
        } catch (\Throwable $erro) {
            Yii::warning("Erro no Mosquitto ao publicar em $canal: " . $erro->getMessage(), 'mosquitto');
        }
    }
}
