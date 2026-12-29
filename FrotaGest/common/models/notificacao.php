<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "notificacao".
 *
 * @property int $id
 * @property int $utilizador_id
 * @property int|null $requisicao_id
 * @property int|null $alerta_id
 * @property string $tipo
 * @property string $titulo
 * @property string|null $mensagem
 * @property int $lida
 * @property string $data_envio
 *
 * @property alerta $alerta
 * @property requisicao $requisicao
 * @property User $utilizador
 */
class notificacao extends \yii\db\ActiveRecord
{
    //para publicar no Mosquitto
    use \common\mosquitto\PublicaNoMosquitto;

    //tipos de notificacao
    public const TIPO_PEDIDO = 'pedido';
    public const TIPO_DOCUMENTO = 'documento';
    public const TIPO_MANUTENCAO = 'manutencao';

    //nomes dos tipos para mostrar no ecra
    public static function tipoLabels()
    {
        return [
            self::TIPO_PEDIDO => 'Pedidos',
            self::TIPO_DOCUMENTO => 'Documentos',
            self::TIPO_MANUTENCAO => 'Manutenção',
        ];
    }

    //criar uma notificacao para um user, usa-se assim: notificacao::criar($id, notificacao::TIPO_PEDIDO, 'Titulo', 'Texto')
    public static function criar($utilizadorId, $tipo, $titulo, $mensagem = null, $requisicaoId = null, $alertaId = null)
    {
        $notificacao = new notificacao();
        $notificacao->utilizador_id = $utilizadorId;
        $notificacao->tipo = $tipo;
        $notificacao->titulo = $titulo;
        $notificacao->mensagem = $mensagem;
        $notificacao->requisicao_id = $requisicaoId;
        $notificacao->alerta_id = $alertaId;
        //comeca por ler
        $notificacao->lida = 0;
        $notificacao->data_envio = date('Y-m-d H:i:s');

        return $notificacao->save();
    }

    //quantas notificacoes o user ainda nao leu
    public static function contarPorLer($utilizadorId)
    {
        return self::find()->where(['utilizador_id' => $utilizadorId, 'lida' => 0])->count();
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'notificacao';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['requisicao_id', 'alerta_id', 'mensagem'], 'default', 'value' => null],
            [['lida'], 'default', 'value' => 0],
            [['utilizador_id', 'tipo', 'titulo', 'data_envio'], 'required'],
            [['utilizador_id', 'requisicao_id', 'alerta_id', 'lida'], 'integer'],
            [['data_envio'], 'date', 'format' => 'php:Y-m-d H:i:s'],
            [['tipo', 'titulo', 'mensagem'], 'string', 'max' => 255],
            [['alerta_id'], 'exist', 'skipOnError' => true, 'targetClass' => alerta::class, 'targetAttribute' => ['alerta_id' => 'id']],
            [['requisicao_id'], 'exist', 'skipOnError' => true, 'targetClass' => requisicao::class, 'targetAttribute' => ['requisicao_id' => 'id']],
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
            'requisicao_id' => 'Requisição',
            'alerta_id' => 'Alerta',
            'tipo' => 'Tipo',
            'titulo' => 'Título',
            'mensagem' => 'Mensagem',
            'lida' => 'Lida',
            'data_envio' => 'Data',
        ];
    }

    /**
     * Gets query for [[Alerta]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAlerta()
    {
        return $this->hasOne(alerta::class, ['id' => 'alerta_id']);
    }

    /**
     * Gets query for [[Requisicao]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRequisicao()
    {
        return $this->hasOne(requisicao::class, ['id' => 'requisicao_id']);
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

    //marcar todas como lidas: o updateAll nao chama o afterSave, por isso o publish e feito aqui
    public static function marcarTodasLidas($utilizadorId)
    {
        $total = self::updateAll(['lida' => 1], ['utilizador_id' => $utilizadorId, 'lida' => 0]);

        if ($total > 0) {
            $myJSON = json_encode(['operacao' => 'LIDAS', 'total' => $total]);
            self::FazPublishNoMosquitto('frotagest/notificacoes/' . $utilizadorId, $myJSON);
        }

        return $total;
    }

    //depois de gravar avisa a app (INSERT ou UPDATE)
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        $myJSON = json_encode([
            'operacao' => $insert ? 'INSERT' : 'UPDATE',
            'id' => $this->id,
            'requisicao_id' => $this->requisicao_id,
            'tipo' => $this->tipo,
            'titulo' => $this->titulo,
            'mensagem' => $this->mensagem,
            'lida' => $this->lida,
            'data_envio' => $this->data_envio,
        ]);

        $this->FazPublishNoMosquitto('frotagest/notificacoes/' . $this->utilizador_id, $myJSON);
    }

    //depois de apagar so e preciso o id
    public function afterDelete()
    {
        parent::afterDelete();

        $myJSON = json_encode(['operacao' => 'DELETE', 'id' => $this->id]);

        $this->FazPublishNoMosquitto('frotagest/notificacoes/' . $this->utilizador_id, $myJSON);
    }
}
