<?php

namespace backend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\manutencao;

/**
 * ManutencaoSearch represents the model behind the search form of `common\models\manutencao`.
 */
class ManutencaoSearch extends manutencao
{
    //que campos da para pesquisar
    public function rules()
    {
        return [
            [['tecnico_id'], 'integer'],
            [['data', 'tipo', 'km', 'horas_trabalho', 'estado'], 'string'],
        ];
    }

    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function search($params, $viaturaId)
    {
        //so as intervencoes desta viatura, os filtros juntam-se a isto
        $query = manutencao::find()->where(['viatura_id' => $viaturaId])->with('tecnico');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            //as mais recentes primeiro
            'sort' => [
                'defaultOrder' => ['data' => SORT_DESC, 'id' => SORT_DESC],
            ],
        ]);

        //carregar o que escrevi nos filtros
        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        //andFilterWhere ignora os filtros que estao vazios
        $query->andFilterWhere(['tecnico_id' => $this->tecnico_id])
            ->andFilterWhere(['like', 'data', $this->data])
            ->andFilterWhere(['like', 'tipo', $this->tipo])
            ->andFilterWhere(['like', 'km', $this->km])
            ->andFilterWhere(['like', 'horas_trabalho', $this->horas_trabalho])
            ->andFilterWhere(['like', 'estado', $this->estado]);

        return $dataProvider;
    }
}
