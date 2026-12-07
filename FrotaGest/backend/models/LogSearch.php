<?php

namespace backend\models;

use common\models\log_auditoria;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Pesquisa e filtros dos logs
 */
class LogSearch extends log_auditoria
{
    //que campos da para pesquisar
    public function rules()
    {
        return [
            [['utilizador_id'], 'integer'],
            [['canal', 'nivel', 'acao', 'data_hora'], 'string'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        //trazer logo os users para nao fazer uma consulta por cada linha
        $query = log_auditoria::find()->with('utilizador');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            //os mais recentes primeiro
            'sort' => [
                'defaultOrder' => ['data_hora' => SORT_DESC, 'id' => SORT_DESC],
            ],
        ]);

        //carregar o que escrevi nos filtros
        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        //andFilterWhere ignora os filtros que estao vazios
        $query->andFilterWhere(['utilizador_id' => $this->utilizador_id])
            ->andFilterWhere(['like', 'canal', $this->canal])
            ->andFilterWhere(['like', 'nivel', $this->nivel])
            ->andFilterWhere(['like', 'acao', $this->acao])
            //da para escrever so o dia, por exemplo 2026-12-07
            ->andFilterWhere(['like', 'data_hora', $this->data_hora]);

        return $dataProvider;
    }
}
