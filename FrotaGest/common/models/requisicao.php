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
    //para publicar no Mosquitto
    use \common\mosquitto\PublicaNoMosquitto;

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

    //por departamento, dias reservados e numero de pedidos nos ultimos $dias dias (aprovados ou em curso)
    //devolve algo como ['Vendas' => ['pedidos' => 2, 'dias' => 9]]
    public static function ocupacaoPorDepartamento($dias = 30)
    {
        $fim = date('Y-m-d');
        $inicio = date('Y-m-d', strtotime('-' . ($dias - 1) . ' days'));

        //with() traz o utilizador e o perfil de uma vez, para nao fazer uma consulta por pedido
        $pedidos = self::find()
            ->with('utilizador.perfil')
            ->where(['estado' => [self::ESTADO_APROVADA, self::ESTADO_EM_CURSO]])
            ->andWhere(['<=', 'data_inicio', $fim])
            ->andWhere(['>=', 'data_fim', $inicio])
            ->all();

        $lista = [];
        foreach ($pedidos as $pedido) {
            $perfil = $pedido->utilizador ? $pedido->utilizador->perfil : null;
            $departamento = $perfil && $perfil->departamento ? $perfil->departamento : 'Sem departamento';

            //dias do pedido que estao dentro do periodo
            $primeiro = new \DateTime(max($pedido->data_inicio, $inicio));
            $ultimo = new \DateTime(min($pedido->data_fim, $fim));
            $diasPedido = $primeiro->diff($ultimo)->days + 1;

            if (!isset($lista[$departamento])) {
                $lista[$departamento] = ['pedidos' => 0, 'dias' => 0];
            }
            $lista[$departamento]['pedidos']++;
            $lista[$departamento]['dias'] += $diasPedido;
        }

        return $lista;
    }

    //a checklist deste pedido de um tipo (rececao ou entrega), null se ainda nao foi preenchida
    public function checklistDoTipo($tipo)
    {
        if (!$this->atribuicao) {
            return null;
        }

        return checklist::findOne(['atribuicao_id' => $this->atribuicao->id, 'tipo' => $tipo]);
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
            //so aceita ligacoes do Google Maps (so quando e novo ou mudou, para nao falhar nos pedidos antigos)
            [['link_trajeto'], 'validarTrajeto', 'when' => function ($model) {
                return $model->isNewRecord || $model->isAttributeChanged('link_trajeto');
            }],
            [['utilizador_id', 'categoria_id', 'data_inicio', 'data_fim', 'motivo', 'data_pedido'], 'required'],
            [['utilizador_id', 'categoria_id'], 'integer'],
            [['data_inicio', 'data_fim'], 'date', 'format' => 'php:Y-m-d'],
            [['data_pedido'], 'date', 'format' => 'php:Y-m-d H:i:s'],
            //antecedencia minima e duracao maxima, os valores vem dos parametros gerais
            //so valida quando o pedido e novo ou quando as datas mudaram
            [['data_inicio'], 'validarAntecedencia', 'when' => function ($model) {
                return $model->isNewRecord || $model->isAttributeChanged('data_inicio');
            }],
            [['data_fim'], 'validarDuracao', 'when' => function ($model) {
                return $model->isNewRecord || $model->isAttributeChanged('data_inicio') || $model->isAttributeChanged('data_fim');
            }],
            [['destino', 'motivo', 'estado', 'motivo_recusa'], 'string', 'max' => 255],
            [['categoria_id'], 'exist', 'skipOnError' => true, 'targetClass' => categoria::class, 'targetAttribute' => ['categoria_id' => 'id']],
            [['utilizador_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['utilizador_id' => 'id']],
        ];
    }

    //o pedido tem de ser feito com a antecedencia minima dos parametros gerais
    public function validarAntecedencia($atributo)
    {
        $dias = (int) parametro::valor('requisicao_antecedencia_min_dias', 1);
        $primeiroDia = date('Y-m-d', strtotime("+$dias days"));

        if ($this->data_inicio < $primeiroDia) {
            $this->addError($atributo, "O pedido tem de ser feito com pelo menos $dias dia(s) de antecedência.");
        }
    }

    //a ligacao tem de ser um URL http(s) do Google Maps
    public function validarTrajeto($atributo)
    {
        if (!$this->$atributo) {
            return;
        }

        $partes = parse_url(trim($this->$atributo));
        $anfitriao = strtolower($partes['host'] ?? '');
        $caminho = $partes['path'] ?? '';
        $esquema = $partes['scheme'] ?? '';

        //maps.app.goo.gl e goo.gl/maps sao as ligacoes curtas do Google Maps
        $google = in_array($anfitriao, ['maps.app.goo.gl', 'maps.google.com', 'www.google.com', 'google.com'])
            && ($anfitriao != 'www.google.com' && $anfitriao != 'google.com' || strpos($caminho, '/maps') === 0)
            || ($anfitriao == 'goo.gl' && strpos($caminho, '/maps') === 0);

        if (!in_array($esquema, ['http', 'https']) || !$google) {
            $this->addError($atributo, 'Escreve uma ligação do Google Maps (https://maps.app.goo.gl/... ou https://www.google.com/maps/...).');
        }
    }

    //o pedido nao pode durar mais do que a duracao maxima dos parametros gerais
    public function validarDuracao($atributo)
    {
        //se o fim for antes do inicio nao da para contar os dias, isso valida-se noutro sitio
        if ($this->data_fim < $this->data_inicio) {
            return;
        }

        $maximo = (int) parametro::valor('requisicao_duracao_max_dias', 15);

        if ($this->getDuracao() > $maximo) {
            $this->addError($atributo, "O pedido não pode durar mais de $maximo dia(s).");
        }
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

    //depois de gravar avisa a app (INSERT ou UPDATE)
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        $myJSON = json_encode([
            'operacao' => $insert ? 'INSERT' : 'UPDATE',
            'id' => $this->id,
            'categoria_id' => $this->categoria_id,
            'estado' => $this->estado,
            'destino' => $this->destino,
            'data_inicio' => $this->data_inicio,
            'data_fim' => $this->data_fim,
            'motivo_recusa' => $this->motivo_recusa,
        ]);

        $this->FazPublishNoMosquitto('frotagest/requisicoes/' . $this->utilizador_id, $myJSON);
    }

    //depois de apagar so e preciso o id
    public function afterDelete()
    {
        parent::afterDelete();

        $myJSON = json_encode(['operacao' => 'DELETE', 'id' => $this->id]);

        $this->FazPublishNoMosquitto('frotagest/requisicoes/' . $this->utilizador_id, $myJSON);
    }
}
