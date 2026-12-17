<?php

namespace frontend\models;

use common\models\categoria;
use common\models\parametro;
use yii\base\Model;

/**
 * PedidoForm guarda e valida os dados do pedido de viatura, passo a passo (RF-FO-06).
 * Passo 1: datas. Passo 2: categoria. Passo 3: destino, motivo e link do Google Maps.
 * O passo 4 e so a confirmacao, por isso nao tem campos.
 * O utilizador, o estado e a data do pedido NAO estao aqui: o controlador e que os preenche.
 */
class PedidoForm extends Model
{
    public $data_inicio;
    public $data_fim;
    public $categoria_id;
    public $destino;
    public $motivo;
    public $link_trajeto;

    /**
     * {@inheritdoc}
     */
    //cada passo so valida os campos que lhe pertencem (cenarios)
    public function scenarios()
    {
        return [
            'passo1' => ['data_inicio', 'data_fim'],
            'passo2' => ['categoria_id'],
            'passo3' => ['destino', 'motivo', 'link_trajeto'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            //passo 1: datas no formato 2026-12-07 (o mesmo que o modelo requisicao valida)
            [['data_inicio', 'data_fim'], 'required', 'on' => 'passo1', 'message' => 'Preencha este campo.'],
            [['data_inicio', 'data_fim'], 'date', 'format' => 'php:Y-m-d', 'on' => 'passo1', 'message' => 'Escolha uma data válida.'],
            //a data final nao pode ser antes da inicial (datas neste formato comparam-se como texto)
            [['data_fim'], 'compare', 'compareAttribute' => 'data_inicio', 'operator' => '>=', 'on' => 'passo1', 'message' => 'A data final não pode ser anterior à inicial.'],
            //antecedencia minima e duracao maxima vem da tabela parametro
            [['data_inicio'], 'validarAntecedencia', 'on' => 'passo1'],
            [['data_fim'], 'validarDuracao', 'on' => 'passo1'],

            //passo 2: a categoria tem de existir
            [['categoria_id'], 'required', 'on' => 'passo2', 'message' => 'Escolha uma categoria.'],
            [['categoria_id'], 'integer', 'on' => 'passo2'],
            [['categoria_id'], 'exist', 'skipOnError' => true, 'targetClass' => categoria::class, 'targetAttribute' => ['categoria_id' => 'id'], 'on' => 'passo2', 'message' => 'A categoria escolhida não existe.'],

            //passo 3: so o motivo e obrigatorio (igual ao modelo requisicao); o destino e o link podem ficar vazios
            [['motivo'], 'required', 'on' => 'passo3', 'message' => 'Indique o motivo do pedido.'],
            [['destino', 'motivo'], 'string', 'max' => 255, 'on' => 'passo3'],
            //o link tem de ser um endereco http ou https
            [['link_trajeto'], 'url', 'validSchemes' => ['http', 'https'], 'on' => 'passo3', 'message' => 'Indique um link válido (começa por http:// ou https://).'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'data_inicio' => 'Data de início',
            'data_fim' => 'Data de fim',
            'categoria_id' => 'Categoria',
            'destino' => 'Destino',
            'motivo' => 'Motivo',
            'link_trajeto' => 'Trajeto (Google Maps)',
        ];
    }

    //o inicio tem de respeitar a antecedencia minima (em dias, da tabela parametro)
    public function validarAntecedencia($attribute)
    {
        $dias = $this->valorParametro('requisicao_antecedencia_min_dias');

        //sem o parametro na tabela nao ha regra a aplicar
        if ($dias === null) {
            return;
        }

        $primeiroDiaPermitido = date('Y-m-d', strtotime("+$dias days"));
        if ($this->$attribute < $primeiroDiaPermitido) {
            $this->addError($attribute, "O pedido tem de ser feito com pelo menos $dias dia(s) de antecedência.");
        }
    }

    //a duracao nao pode passar o maximo (em dias, da tabela parametro); conta o primeiro e o ultimo dia
    public function validarDuracao($attribute)
    {
        $maximo = $this->valorParametro('requisicao_duracao_max_dias');

        //so faz sentido se as duas datas estiverem certas
        if ($maximo === null || $this->hasErrors('data_inicio') || $this->hasErrors('data_fim')) {
            return;
        }

        $inicio = new \DateTime($this->data_inicio);
        $fim = new \DateTime($this->data_fim);
        $duracao = $inicio->diff($fim)->days + 1;

        if ($duracao > $maximo) {
            $this->addError($attribute, "A duração máxima de um pedido é de $maximo dias.");
        }
    }

    //le um valor inteiro da tabela parametro, null se a chave nao existir
    private function valorParametro($chave)
    {
        $parametro = parametro::findOne(['chave' => $chave]);

        return $parametro ? (int) $parametro->valor : null;
    }
}
