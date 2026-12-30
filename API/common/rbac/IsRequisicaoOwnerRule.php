<?php

namespace common\rbac;

use yii\rbac\Rule;

/**
 * Regra do dono - ve se a requisicao e do user que esta com login
 */
class IsRequisicaoOwnerRule extends Rule
{
    public $name = 'isRequisicaoOwner';

    //$user e o id do user, $params vem do can('x', ['requisicao' => $model])
    public function execute($user, $item, $params)
    {
        return isset($params['requisicao']) ? $params['requisicao']->utilizador_id == $user : false;
    }
}
