<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "anexo".
 *
 * @property int $id
 * @property int $viatura_id
 * @property int|null $checklist_id
 * @property string $categoria
 * @property string $tipo
 * @property string $ficheiro
 * @property string|null $data_validade
 * @property string $data_registo
 *
 * @property checklist $checklist
 * @property viatura $viatura
 */
class anexo extends \yii\db\ActiveRecord
{
    //categoria dos anexos que sao documentos legais (os outros sao fotografias das checklists)
    const CATEGORIA_DOCUMENTO = 'documento';

    //ficheiro escolhido no formulario, nao e uma coluna da tabela
    public $ficheiroUpload;

    //tipos de documento que aparecem na lista
    public static function tipoLabels()
    {
        return [
            'seguro' => 'Seguro',
            'inspecao' => 'Inspeção',
            'iuc' => 'IUC',
        ];
    }

    //ver se o documento ja passou da validade
    public function expirou()
    {
        return $this->data_validade !== null && $this->data_validade < date('Y-m-d');
    }

    //guardar o ficheiro na pasta uploads e ficar com o caminho no campo ficheiro
    public function guardarFicheiro()
    {
        if ($this->ficheiroUpload) {
            //nome novo para nao haver dois ficheiros com o mesmo nome
            $caminho = 'uploads/documentos/' . uniqid() . '.' . $this->ficheiroUpload->extension;

            if ($this->ficheiroUpload->saveAs('@webroot/' . $caminho)) {
                $this->ficheiro = $caminho;
            }
        }
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'anexo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['checklist_id', 'data_validade'], 'default', 'value' => null],
            [['viatura_id', 'categoria', 'tipo', 'ficheiro', 'data_registo'], 'required'],
            [['viatura_id', 'checklist_id'], 'integer'],
            [['data_validade'], 'date', 'format' => 'php:Y-m-d'],
            [['data_registo'], 'date', 'format' => 'php:Y-m-d H:i:s'],
            [['categoria', 'tipo', 'ficheiro'], 'string', 'max' => 255],
            //so nos documentos legais: tipo da lista, validade e ficheiro (pdf ou imagem ate 5MB) obrigatorios
            [['tipo'], 'in', 'range' => array_keys(self::tipoLabels()), 'message' => 'Escolhe o tipo de documento.', 'when' => function ($model) {
                return $model->categoria == self::CATEGORIA_DOCUMENTO;
            }],
            [['data_validade'], 'required', 'message' => 'Escreve a data de validade.', 'when' => function ($model) {
                return $model->categoria == self::CATEGORIA_DOCUMENTO;
            }],
            [['ficheiroUpload'], 'file', 'skipOnEmpty' => false, 'extensions' => 'pdf, png, jpg, jpeg', 'maxSize' => 5 * 1024 * 1024,
                'uploadRequired' => 'Escolhe o ficheiro do documento.', 'when' => function ($model) {
                    return $model->categoria == self::CATEGORIA_DOCUMENTO;
                }],
            [['checklist_id'], 'exist', 'skipOnError' => true, 'targetClass' => checklist::class, 'targetAttribute' => ['checklist_id' => 'id']],
            [['viatura_id'], 'exist', 'skipOnError' => true, 'targetClass' => viatura::class, 'targetAttribute' => ['viatura_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'viatura_id' => 'Viatura ID',
            'checklist_id' => 'Checklist ID',
            'categoria' => 'Categoria',
            'tipo' => 'Tipo',
            'ficheiroUpload' => 'Ficheiro (PDF, JPG ou PNG)',
            'ficheiro' => 'Ficheiro',
            'data_validade' => 'Validade',
            'data_registo' => 'Registado em',
        ];
    }

    /**
     * Gets query for [[Checklist]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChecklist()
    {
        return $this->hasOne(checklist::class, ['id' => 'checklist_id']);
    }

    /**
     * Gets query for [[Viatura]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getViatura()
    {
        return $this->hasOne(viatura::class, ['id' => 'viatura_id']);
    }

}
