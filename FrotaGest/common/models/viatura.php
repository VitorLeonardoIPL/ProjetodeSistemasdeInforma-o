<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "viatura".
 *
 * @property int $id
 * @property int $categoria_id
 * @property string $matricula
 * @property string $marca
 * @property string $modelo
 * @property string $combustivel
 * @property string|null $caracteristicas
 * @property string|null $foto
 * @property string|null $qr_code
 * @property string $estado
 * @property int $km_atual
 * @property string|null $calendar_id
 *
 * @property alerta[] $alertas
 * @property anexo[] $anexos
 * @property atribuicao[] $atribuicaos
 * @property categoria $categoria
 * @property manutencao[] $manutencaos
 */
class viatura extends \yii\db\ActiveRecord
{
    //para publicar no Mosquitto
    use \common\mosquitto\PublicaNoMosquitto;

    public const ESTADO_DISPONIVEL = 'disponivel';
    public const ESTADO_MANUTENCAO = 'em manutencao';
    public const ESTADO_INDISPONIVEL = 'indisponivel';
    public const ESTADO_APAGADA = 'apagada';

    //ficheiro escolhido no formulario, nao e uma coluna da tabela
    public $imageFile;

    //combustiveis que aparecem na lista
    public static function combustivelList()
    {
        return [
            'Gasolina' => 'Gasolina',
            'Diesel' => 'Diesel',
            'Elétrico' => 'Elétrico',
            'Híbrido' => 'Híbrido',
        ];
    }

    //guardar a imagem na pasta uploads e ficar com o caminho no campo foto
    public function guardarFoto()
    {
        //se nao escolheu nenhuma imagem fica a que ja estava
        if ($this->imageFile) {
            //nome novo para nao haver duas imagens com o mesmo nome
            $caminho = 'uploads/viaturas/' . uniqid() . '.' . $this->imageFile->extension;

            if ($this->imageFile->saveAs('@webroot/' . $caminho)) {
                $this->foto = $caminho;
            }
        }
    }

    //endereco da foto para o front-office (a foto fica em backend/web, noutra aplicacao)
    //troca /frontend/web por /backend/web, por isso serve em qualquer pasta e no servidor
    public function urlFoto()
    {
        if (!$this->foto) {
            return null;
        }

        $backend = Yii::$app->params['backendUrl'] ?? str_replace('/frontend/web', '/backend/web', Yii::$app->request->baseUrl);

        return $backend . '/' . $this->foto;
    }

    //percentagem dos ultimos $dias dias em que a viatura esteve reservada (pedidos aprovados ou em curso)
    public function taxaOcupacao($dias = 30)
    {
        $fim = date('Y-m-d');
        $inicio = date('Y-m-d', strtotime('-' . ($dias - 1) . ' days'));

        //pedidos desta viatura que tocam no periodo
        $pedidos = requisicao::find()
            ->joinWith('atribuicao')
            ->where(['atribuicao.viatura_id' => $this->id])
            ->andWhere(['requisicao.estado' => [requisicao::ESTADO_APROVADA, requisicao::ESTADO_EM_CURSO]])
            ->andWhere(['<=', 'requisicao.data_inicio', $fim])
            ->andWhere(['>=', 'requisicao.data_fim', $inicio])
            ->all();

        //marcar os dias ocupados, cada dia conta uma vez so
        $ocupados = [];
        foreach ($pedidos as $pedido) {
            //so os dias do pedido que estao dentro do periodo
            $dia = max($pedido->data_inicio, $inicio);
            $ultimo = min($pedido->data_fim, $fim);
            while ($dia <= $ultimo) {
                $ocupados[$dia] = true;
                $dia = date('Y-m-d', strtotime($dia . ' +1 day'));
            }
        }

        return round(count($ocupados) * 100 / $dias);
    }

    //ultimo dia em que a viatura foi usada ou ficou reservada, null se nunca teve pedidos
    public function ultimaUtilizacao()
    {
        return requisicao::find()
            ->joinWith('atribuicao')
            ->where(['atribuicao.viatura_id' => $this->id])
            ->andWhere(['requisicao.estado' => [requisicao::ESTADO_APROVADA, requisicao::ESTADO_EM_CURSO, requisicao::ESTADO_CONCLUIDA]])
            ->max('requisicao.data_fim');
    }

    //ver se a viatura tem pedidos aprovados ou em curso de hoje para a frente
    public function temPedidosFuturos()
    {
        $total = atribuicao::find()
            ->joinWith('requisicao')
            ->where(['atribuicao.viatura_id' => $this->id])
            ->andWhere(['requisicao.estado' => [requisicao::ESTADO_APROVADA, requisicao::ESTADO_EM_CURSO]])
            ->andWhere(['>=', 'requisicao.data_fim', date('Y-m-d')])
            ->count();

        return $total > 0;
    }

    //nomes dos estados para mostrar no ecra
    public static function estadoLabels(): array
    {
        return [
            self::ESTADO_DISPONIVEL => 'Disponível',
            self::ESTADO_MANUTENCAO => 'Em manutenção',
            self::ESTADO_INDISPONIVEL => 'Indisponível',
            self::ESTADO_APAGADA => 'Removida',
        ];
    }

    //ver se a viatura esta livre entre as duas datas
    public function estaLivre($inicio, $fim)
    {
        //se nao estiver disponivel (manutencao, indisponivel ou removida) nao serve
        if ($this->estado != self::ESTADO_DISPONIVEL) {
            return false;
        }

        //contar os pedidos aprovados ou em curso desta viatura que apanham estas datas
        $ocupada = atribuicao::find()
            ->joinWith('requisicao')
            ->where(['atribuicao.viatura_id' => $this->id])
            ->andWhere(['requisicao.estado' => [requisicao::ESTADO_APROVADA, requisicao::ESTADO_EM_CURSO]])
            //o outro pedido comeca antes de este acabar e acaba depois de este comecar
            ->andWhere(['<=', 'requisicao.data_inicio', $fim])
            ->andWhere(['>=', 'requisicao.data_fim', $inicio])
            ->count();

        return $ocupada == 0;
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'viatura';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['caracteristicas', 'foto', 'qr_code', 'calendar_id'], 'default', 'value' => null],
            [['estado'], 'default', 'value' => 'disponivel'],
            [['km_atual'], 'default', 'value' => 0],
            [['categoria_id', 'matricula', 'marca', 'modelo', 'combustivel'], 'required'],
            [['categoria_id'], 'integer'],
            //os km nao podem ser negativos
            [['km_atual'], 'integer', 'min' => 0],
            //so os combustiveis da lista
            [['combustivel'], 'in', 'range' => array_keys(self::combustivelList())],
            //a foto tem de ser uma imagem ate 2MB, pode ficar vazia
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg', 'maxSize' => 2 * 1024 * 1024],
            [['caracteristicas'], 'string'],
            [['matricula', 'marca', 'modelo', 'combustivel', 'foto', 'qr_code', 'estado', 'calendar_id'], 'string', 'max' => 255],
            [['estado'], 'in', 'range' => array_keys(self::estadoLabels())],
            [['matricula'], 'unique'],
            [['categoria_id'], 'exist', 'skipOnError' => true, 'targetClass' => categoria::class, 'targetAttribute' => ['categoria_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'categoria_id' => 'Categoria',
            'matricula' => 'Matrícula',
            'marca' => 'Marca',
            'modelo' => 'Modelo',
            'combustivel' => 'Combustível',
            'caracteristicas' => 'Características',
            'foto' => 'Foto',
            'imageFile' => 'Foto',
            'qr_code' => 'Código QR',
            'estado' => 'Estado',
            'km_atual' => 'Km atuais',
            'calendar_id' => 'ID do calendário Google',
        ];
    }

    /**
     * Gets query for [[Alertas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAlertas()
    {
        return $this->hasMany(alerta::class, ['viatura_id' => 'id']);
    }

    /**
     * Gets query for [[Anexos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAnexos()
    {
        return $this->hasMany(anexo::class, ['viatura_id' => 'id']);
    }

    /**
     * Gets query for [[Atribuicaos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAtribuicaos()
    {
        return $this->hasMany(atribuicao::class, ['viatura_id' => 'id']);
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
     * Gets query for [[Manutencaos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getManutencaos()
    {
        return $this->hasMany(manutencao::class, ['viatura_id' => 'id']);
    }

    //depois de gravar avisa a app (INSERT ou UPDATE)
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        $myJSON = json_encode([
            'operacao' => $insert ? 'INSERT' : 'UPDATE',
            'id' => $this->id,
            'categoria_id' => $this->categoria_id,
            'matricula' => $this->matricula,
            'marca' => $this->marca,
            'modelo' => $this->modelo,
            'combustivel' => $this->combustivel,
            'estado' => $this->estado,
            'km_atual' => $this->km_atual,
        ]);

        $this->FazPublishNoMosquitto('frotagest/viaturas', $myJSON);
    }

    //depois de apagar so e preciso o id
    public function afterDelete()
    {
        parent::afterDelete();

        $myJSON = json_encode(['operacao' => 'DELETE', 'id' => $this->id]);

        $this->FazPublishNoMosquitto('frotagest/viaturas', $myJSON);
    }
}
