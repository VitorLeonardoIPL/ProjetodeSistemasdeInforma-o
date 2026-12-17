<?php

namespace frontend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\viatura;

/**
 * ViaturaSearch representa os filtros do catalogo de viaturas do front-office (RF-FO-04).
 */
class ViaturaSearch extends viatura
{
    //campo de texto unico: procura na marca, no modelo e na matricula (nao existe na tabela)
    public $pesquisa;

    //periodo pedido (AAAA-MM-DD); tambem nao existem na tabela
    public $data_inicio;
    public $data_fim;

    /**
     * {@inheritdoc}
     */
    //que campos da para pesquisar
    public function rules()
    {
        return [
            [['categoria_id'], 'integer'],
            [['pesquisa', 'combustivel'], 'string'],
            //as datas tem o formato 2026-12-07 (o mesmo que os modelos validam)
            [['data_inicio', 'data_fim'], 'date', 'format' => 'php:Y-m-d', 'message' => 'Escolha uma data válida.'],
            //o periodo precisa das duas datas: se so uma estiver preenchida, a outra passa a ser obrigatoria
            [['data_fim'], 'required', 'when' => fn($model) => !empty($model->data_inicio), 'message' => 'Indique também a data final.'],
            [['data_inicio'], 'required', 'when' => fn($model) => !empty($model->data_fim), 'message' => 'Indique também a data inicial.'],
            //a data final nao pode ser antes da inicial (datas neste formato comparam-se como texto)
            [['data_fim'], 'compare', 'compareAttribute' => 'data_inicio', 'operator' => '>=', 'message' => 'A data final não pode ser anterior à inicial.'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return array_merge(parent::attributeLabels(), [
            'pesquisa' => 'Pesquisar',
            'data_inicio' => 'De',
            'data_fim' => 'Até',
        ]);
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     * @param string|null $formName Form name to be used into `->load()` method.
     *
     * @return ActiveDataProvider
     */
    public function search($params, $formName = null)
    {
        //trazer logo as categorias para nao fazer uma consulta por cada viatura
        //as viaturas apagadas nunca aparecem no catalogo
        $query = viatura::find()
            ->with('categoria')
            ->where(['<>', 'estado', viatura::ESTADO_APAGADA]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        //carrega o que escrevi nos filtros
        $this->load($params, $formName);

        if (!$this->validate()) {
            return $dataProvider;
        }

        //andFilterWhere ignora os filtros que estao vazios
        //categoria e combustivel vem de uma lista, por isso comparam o valor certo
        $query->andFilterWhere([
            'categoria_id' => $this->categoria_id,
            'combustivel' => $this->combustivel,
        ]);

        //o texto procura em qualquer um dos tres campos (OR); se estiver vazio e ignorado
        $query->andFilterWhere(['or',
            ['like', 'marca', $this->pesquisa],
            ['like', 'modelo', $this->pesquisa],
            ['like', 'matricula', $this->pesquisa],
        ]);

        //com o periodo escolhido ficam so as viaturas livres nesse periodo
        //usa o estaLivre() do modelo viatura, para a regra ser a mesma em todo o lado
        if ($this->data_inicio && $this->data_fim) {
            $livres = [];

            //(clone) para nao mexer na query original: percorre as viaturas que passaram nos outros filtros
            foreach ((clone $query)->all() as $viatura) {
                if ($viatura->estaLivre($this->data_inicio, $this->data_fim)) {
                    $livres[] = $viatura->id;
                }
            }

            //sem nenhuma livre a lista de ids vai vazia e a query nao devolve nada
            $query->andWhere(['id' => $livres]);
        }

        return $dataProvider;
    }
}
