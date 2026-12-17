<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "log_auditoria".
 *
 * @property int $id
 * @property int|null $utilizador_id
 * @property string $canal
 * @property string $nivel
 * @property string $acao
 * @property string|null $tabela_afetada
 * @property int|null $registo_id
 * @property string|null $detalhe
 * @property string $data_hora
 *
 * @property User $utilizador
 */
class log_auditoria extends \yii\db\ActiveRecord
{
    //niveis do log
    public const NIVEL_INFO = 'info';
    public const NIVEL_AVISO = 'aviso';
    public const NIVEL_ERRO = 'erro';

    public static function nivelLabels()
    {
        return [
            self::NIVEL_INFO => 'Info',
            self::NIVEL_AVISO => 'Aviso',
            self::NIVEL_ERRO => 'Erro',
        ];
    }

    //de onde veio o registo
    public static function canalLabels()
    {
        return [
            'backoffice' => 'Back-office',
            'frontoffice' => 'Front-office',
            'app' => 'App mobile',
            'consola' => 'Consola',
        ];
    }

    //escrever uma linha no log, usa-se assim: log_auditoria::registar('Aprovou pedido', 'requisicao', $id)
    public static function registar($acao, $tabela = null, $registoId = null, $detalhe = null, $nivel = self::NIVEL_INFO)
    {
        //o canal sabe-se pelo id da aplicacao que esta a correr
        $canais = [
            'app-backend' => 'backoffice',
            'app-frontend' => 'frontoffice',
            'app-console' => 'consola',
        ];

        $log = new log_auditoria();
        //na consola nao ha user com login
        $log->utilizador_id = Yii::$app->has('user') && !Yii::$app->user->isGuest ? Yii::$app->user->id : null;
        $log->canal = $canais[Yii::$app->id] ?? Yii::$app->id;
        //os pedidos da app Android entram pelo modulo api do backend, por isso o canal e a app
        if (Yii::$app->controller && Yii::$app->controller->module->id == 'api') {
            $log->canal = 'app';
        }
        $log->nivel = $nivel;
        $log->acao = $acao;
        $log->tabela_afetada = $tabela;
        $log->registo_id = $registoId;
        //o campo so leva 255 caracteres
        $log->detalhe = $detalhe === null ? null : mb_substr($detalhe, 0, 255);
        $log->data_hora = date('Y-m-d H:i:s');

        return $log->save();
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'log_auditoria';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['utilizador_id', 'tabela_afetada', 'registo_id', 'detalhe'], 'default', 'value' => null],
            [['utilizador_id', 'registo_id'], 'integer'],
            [['canal', 'nivel', 'acao', 'data_hora'], 'required'],
            [['data_hora'], 'date', 'format' => 'php:Y-m-d H:i:s'],
            [['canal', 'nivel', 'acao', 'tabela_afetada', 'detalhe'], 'string', 'max' => 255],
            [['utilizador_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['utilizador_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'utilizador_id' => 'Utilizador',
            'canal' => 'Canal',
            'nivel' => 'Nível',
            'acao' => 'Ação',
            'tabela_afetada' => 'Tabela',
            'registo_id' => 'Registo',
            'detalhe' => 'Detalhe',
            'data_hora' => 'Data e hora',
        ];
    }

    /**
     * Gets query for [[Utilizador]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUtilizador()
    {
        return $this->hasOne(User::class, ['id' => 'utilizador_id']);
    }

}
