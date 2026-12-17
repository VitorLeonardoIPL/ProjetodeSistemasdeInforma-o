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
    //intervalo de datas do filtro (nao sao colunas da tabela)
    public $data_de;
    public $data_ate;

    //que campos da para pesquisar
    public function rules()
    {
        return [
            [['utilizador_id'], 'integer'],
            [['canal', 'nivel', 'acao'], 'string'],
            //as datas escrevem-se assim: 2026-12-07
            [['data_de', 'data_ate'], 'date', 'format' => 'php:Y-m-d', 'message' => 'Escreve a data assim: 2026-12-07.'],
            //a data final nao pode ser antes da inicial
            [['data_ate'], 'compare', 'compareAttribute' => 'data_de', 'operator' => '>=',
                'message' => 'A data final tem de ser igual ou depois da inicial.'],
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
            //do primeiro segundo do dia inicial ate ao ultimo segundo do dia final
            ->andFilterWhere(['>=', 'data_hora', $this->data_de ? $this->data_de . ' 00:00:00' : null])
            ->andFilterWhere(['<=', 'data_hora', $this->data_ate ? $this->data_ate . ' 23:59:59' : null]);

        return $dataProvider;
    }
}
