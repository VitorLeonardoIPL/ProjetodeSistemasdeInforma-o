<?php

namespace backend\models;

use common\models\User;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Pesquisa e filtros da lista de utilizadores
 */
class UserSearch extends User
{
    //o role nao esta na tabela user, por isso crio aqui o atributo para o filtro
    public $role;

    //que campos da para pesquisar
    public function rules(): array
    {
        return [
            [['id', 'status'], 'integer'],
            [['username', 'email', 'role'], 'safe'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = User::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            //ordem da lista: ativos (10), inativos (9) e removidos (0)
            'sort' => [
                'defaultOrder' => ['status' => SORT_DESC, 'id' => SORT_ASC],
            ],
        ]);

        //carrega o que escrevi nos filtros
        $this->load($params);
        if (!$this->validate()) {
            return $dataProvider;
        }

        //andFilterWhere ignora os filtros que estao vazios
        $query->andFilterWhere(['id' => $this->id]);
        //o false e para o LIKE nao por os %, senao o 0 tambem apanhava o 10
        $query->andFilterWhere(['like', 'status', $this->status, false])
            ->andFilterWhere(['like', 'username', $this->username])
            ->andFilterWhere(['like', 'email', $this->email]);

        //juntar a tabela auth_assignment usando a relacao assignments que esta no model User
        $query->joinWith(['assignments']);

        //so ficam os users que tem o role escolhido na lista
        //(o item_name da auth_assignment e o nome do role)
        $query->andFilterWhere([
            'auth_assignment.item_name' => $this->role,
        ]);

        //se um user tivesse varios roles aparecia varias vezes, o groupBy deixa so uma linha por user
        $query->groupBy('user.id');

        return $dataProvider;
    }
}
