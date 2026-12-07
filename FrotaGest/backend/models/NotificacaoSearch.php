<?php

namespace backend\models;

use common\models\notificacao;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Pesquisa e filtros das notificacoes
 */
class NotificacaoSearch extends notificacao
{
    //que campos da para pesquisar
    public function rules()
    {
        return [
            [['lida'], 'integer'],
            [['tipo', 'titulo'], 'string'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params, $utilizadorId)
    {
        //so as notificacoes do user, os filtros juntam-se a isto
        $query = notificacao::find()->where(['utilizador_id' => $utilizadorId]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            //as mais recentes primeiro
            'sort' => [
                'defaultOrder' => ['data_envio' => SORT_DESC, 'id' => SORT_DESC],
            ],
        ]);

        //carregar o que escrevi nos filtros
        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        //andFilterWhere ignora os filtros que estao vazios
        $query->andFilterWhere(['lida' => $this->lida])
            ->andFilterWhere(['like', 'tipo', $this->tipo])
            ->andFilterWhere(['like', 'titulo', $this->titulo]);

        return $dataProvider;
    }
}
