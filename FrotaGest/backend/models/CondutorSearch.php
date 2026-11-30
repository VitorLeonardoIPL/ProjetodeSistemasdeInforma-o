<?php

namespace backend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\condutor;

/**
 * CondutorSearch represents the model behind the search form of `common\models\condutor`.
 */
class CondutorSearch extends condutor
{
    /**
     * {@inheritdoc}
     */
    //que campos da para pesquisar
    public function rules()
    {
        return [
            [['id', 'ativo'], 'integer'],
            [['nome', 'n_carta', 'validade_carta', 'telefone'], 'safe'],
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
     * Creates data provider instance with search query applied
     *
     * @param array $params
     * @param string|null $formName Form name to be used into `->load()` method.
     *
     * @return ActiveDataProvider
     */
    public function search($params, $formName = null)
    {
        //trazer logo as contas para nao fazer uma consulta por cada linha
        $query = condutor::find()->with('utilizador');

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            //mostra primeiro os ativos e no fim os removidos
            'sort' => [
                'defaultOrder' => ['ativo' => SORT_DESC, 'id' => SORT_ASC],
            ],
        ]);

        //carrega o que escrevi nos filtros
        $this->load($params, $formName);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'validade_carta' => $this->validade_carta,
        ]);

        //andFilterWhere ignora os filtros que estao vazios
        $query->andFilterWhere(['like', 'ativo', $this->ativo, false])
            ->andFilterWhere(['like', 'nome', $this->nome])
            ->andFilterWhere(['like', 'n_carta', $this->n_carta])
            ->andFilterWhere(['like', 'telefone', $this->telefone]);

        return $dataProvider;
    }
}
