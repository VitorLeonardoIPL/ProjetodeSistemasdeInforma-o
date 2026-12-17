<?php

namespace backend\models;

use common\models\parametro;
use Yii;
use yii\base\Model;

/**
 * Formulario dos parametros gerais (nao tem tabela propria, le e grava na tabela parametro)
 */
//cada propriedade tem o nome da chave da tabela parametro
//o carregar() poe no form o valor que esta na BD e o guardar() grava so o que mudou
class ParametroForm extends Model
{
    public $requisicao_antecedencia_min_dias;
    public $requisicao_duracao_max_dias;
    public $viatura_parada_dias;
    public $sessao_expiracao_min;

    //chaves que o ecra mexe (as alerta_dias_* sao do outro ecra dos alertas)
    public static function chaveList()
    {
        return [
            'requisicao_antecedencia_min_dias',
            'requisicao_duracao_max_dias',
            'viatura_parada_dias',
            'sessao_expiracao_min',
        ];
    }

    public function rules()
    {
        return [
            //todos obrigatorios
            [self::chaveList(), 'required', 'message' => 'Preenche este campo.'],
            //primeiro tem de ser um numero inteiro, depois dentro do intervalo (so mostra um erro de cada vez)
            [self::chaveList(), 'integer', 'message' => 'Escreve um número inteiro.'],
            [['requisicao_antecedencia_min_dias'], 'integer', 'min' => 0, 'max' => 30,
                'tooSmall' => 'O mínimo é {min}.', 'tooBig' => 'O máximo é {max}.'],
            [['requisicao_duracao_max_dias', 'viatura_parada_dias'], 'integer', 'min' => 1, 'max' => 365,
                'tooSmall' => 'O mínimo é {min}.', 'tooBig' => 'O máximo é {max}.'],
            [['sessao_expiracao_min'], 'integer', 'min' => 5, 'max' => 1440,
                'tooSmall' => 'O mínimo é {min}.', 'tooBig' => 'O máximo é {max}.'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'requisicao_antecedencia_min_dias' => 'Antecedência mínima do pedido (dias)',
            'requisicao_duracao_max_dias' => 'Duração máxima do pedido (dias)',
            'viatura_parada_dias' => 'Dias sem uso para a viatura ser considerada parada',
            'sessao_expiracao_min' => 'Expiração da sessão (minutos)',
        ];
    }

    //por no form o que esta guardado na tabela parametro
    public function carregar()
    {
        foreach (self::chaveList() as $chave) {
            $this->$chave = parametro::valor($chave);
        }
    }

    //gravar na tabela so os parametros que mudaram, devolve o texto do que mudou para o log
    public function guardar()
    {
        $mudancas = [];

        foreach (self::chaveList() as $chave) {
            $parametro = parametro::findOne(['chave' => $chave]);

            //se a linha nao existir ou o valor for igual, nao faz nada
            if ($parametro === null || $parametro->valor == $this->$chave) {
                continue;
            }

            $mudancas[] = $chave . ': ' . $parametro->valor . ' > ' . $this->$chave;

            //quem mudou e quando nao vem do form
            $parametro->valor = (string) $this->$chave;
            $parametro->atualizado_por = Yii::$app->user->id;
            $parametro->atualizado_em = date('Y-m-d H:i:s');
            $parametro->save();
        }

        return implode('; ', $mudancas);
    }
}
