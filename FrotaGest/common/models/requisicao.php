<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "requisicao".
 *
 * @property int $id
 * @property int $utilizador_id
 * @property int $categoria_id
 * @property string $data_inicio
 * @property string $data_fim
 * @property string|null $destino
 * @property string|null $link_trajeto
 * @property string $motivo
 * @property string $estado
 * @property string|null $motivo_recusa
 * @property string $data_pedido
 *
 * @property atribuicao[] $atribuicaos
 * @property categoria $categoria
 * @property notificacao[] $notificacaos
 * @property User $utilizador
 */
class requisicao extends \yii\db\ActiveRecord
{
    //estados do pedido
    public const ESTADO_PENDENTE = 'pendente';
    public const ESTADO_APROVADA = 'aprovada';
    public const ESTADO_RECUSADA = 'recusada';
    public const ESTADO_EM_CURSO = 'em curso';
    public const ESTADO_CONCLUIDA = 'concluida';
    public const ESTADO_CANCELADA = 'cancelada';

    //nomes dos estados para mostrar no ecra
    public static function estadoLabels()
    {
        return [
            self::ESTADO_PENDENTE => 'Pendente',
            self::ESTADO_APROVADA => 'Aprovada',
            self::ESTADO_RECUSADA => 'Recusada',
            self::ESTADO_EM_CURSO => 'Em curso',
            self::ESTADO_CONCLUIDA => 'Concluída',
            self::ESTADO_CANCELADA => 'Cancelada',
        ];
    }

    //viaturas da categoria pedida que estao livres nestas datas, para a lista do formulario
    public function listaViaturasLivres()
    {
        $viaturas = viatura::find()->where(['categoria_id' => $this->categoria_id])->all();
        $lista = [];

        foreach ($viaturas as $viatura) {
            if ($viatura->estaLivre($this->data_inicio, $this->data_fim)) {
                //chave = id, valor = o que aparece na lista
                $lista[$viatura->id] = "$viatura->matricula - $viatura->marca $viatura->modelo";
            }
        }

        return $lista;
    }

    //contar as viaturas livres
    public function getViaturasLivres()
    {
        return count($this->listaViaturasLivres());
    }

    //linhas do log que sao deste pedido, da mais antiga para a mais recente
    public function getTrilha()
    {
        return $this->hasMany(log_auditoria::class, ['registo_id' => 'id'])
            ->andWhere(['tabela_afetada' => 'requisicao'])
            ->orderBy(['data_hora' => SORT_ASC, 'id' => SORT_ASC]);
    }

    //a atribuicao deste pedido (cada pedido so tem uma)
    public function getAtribuicao()
    {
        return $this->hasOne(atribuicao::class, ['requisicao_id' => 'id']);
    }

    //numero de dias do pedido, conta o primeiro e o ultimo
    public function getDuracao()
    {
        $inicio = new \DateTime($this->data_inicio);
        $fim = new \DateTime($this->data_fim);

        return $inicio->diff($fim)->days + 1;
    }

    //km da entrega menos km da rececao, null se ainda faltar alguma checklist
    public function getKmPercorridos()
    {
        if (!$this->atribuicao) {
            return null;
        }

        $rececao = checklist::findOne(['atribuicao_id' => $this->atribuicao->id, 'tipo' => checklist::TIPO_RECECAO]);
        $entrega = checklist::findOne(['atribuicao_id' => $this->atribuicao->id, 'tipo' => checklist::TIPO_ENTREGA]);

        if (!$rececao || !$entrega) {
            return null;
        }

        return $entrega->km - $rececao->km;
    }

    //somar os litros das faturas deste pedido
    public function getLitros()
    {
        if (!$this->atribuicao) {
            return 0;
        }

        return fatura_combustivel::find()->where(['atribuicao_id' => $this->atribuicao->id])->sum('litros');
    }

    //somar o valor das faturas deste pedido
    public function getValorCombustivel()
    {
        if (!$this->atribuicao) {
            return 0;
        }

        return fatura_combustivel::find()->where(['atribuicao_id' => $this->atribuicao->id])->sum('valor');
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'requisicao';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['destino', 'link_trajeto', 'motivo_recusa'], 'default', 'value' => null],
            [['estado'], 'default', 'value' => self::ESTADO_PENDENTE],
            //so aceitar os estados da lista
            [['estado'], 'in', 'range' => array_keys(self::estadoLabels())],
            //link do google maps
            [['link_trajeto'], 'string'],
            [['utilizador_id', 'categoria_id', 'data_inicio', 'data_fim', 'motivo', 'data_pedido'], 'required'],
            [['utilizador_id', 'categoria_id'], 'integer'],
            [['data_inicio', 'data_fim'], 'date', 'format' => 'php:Y-m-d'],
            [['data_pedido'], 'date', 'format' => 'php:Y-m-d H:i:s'],
            [['destino', 'motivo', 'estado', 'motivo_recusa'], 'string', 'max' => 255],
            [['categoria_id'], 'exist', 'skipOnError' => true, 'targetClass' => categoria::class, 'targetAttribute' => ['categoria_id' => 'id']],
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
            'categoria_id' => 'Categoria',
            'data_inicio' => 'Data de início',
            'data_fim' => 'Data de fim',
            'destino' => 'Destino',
            'link_trajeto' => 'Trajeto (Google Maps)',
            'motivo' => 'Motivo',
            'estado' => 'Estado',
            'motivo_recusa' => 'Motivo da recusa',
            'data_pedido' => 'Data do pedido',
        ];
    }

    /**
     * Gets query for [[Atribuicaos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAtribuicaos()
    {
        return $this->hasMany(atribuicao::class, ['requisicao_id' => 'id']);
    }

    /**
     * Gets query for [[Categoria]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategoria()
    {
        return $this->hasOne(categoria::class, ['id' => 'categoria_id']);
    }

    /**
     * Gets query for [[Notificacaos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNotificacaos()
    {
        return $this->hasMany(notificacao::class, ['requisicao_id' => 'id']);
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
