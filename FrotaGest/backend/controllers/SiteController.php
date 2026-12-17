<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\LoginForm;
use common\models\parametro;
use common\models\requisicao;
use common\models\viatura;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\Response;

/**
 * Site controller
 */
class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['login', 'error'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                    [
                        //para ver o dashboard tem de poder entrar no backoffice
                        'actions' => ['index'],
                        'allow' => true,
                        'roles' => ['acederBackoffice'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions(): array
    {
        return [
            'error' => [
                'class' => ErrorAction::class,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex(): string
    {
        $ocupacao = [];
        $departamentos = [];
        $paradas = [];

        //o dashboard de ocupacao so e calculado para quem tem a permissao
        if (Yii::$app->user->can('verDashboard')) {
            $diasParada = (int) parametro::valor('viatura_parada_dias', 30);
            $limite = date('Y-m-d', strtotime("-$diasParada days"));

            foreach (viatura::find()->where(['<>', 'estado', viatura::ESTADO_APAGADA])->orderBy('matricula')->all() as $viatura) {
                //taxa de ocupacao dos ultimos 30 dias
                $ocupacao[] = ['matricula' => $viatura->matricula, 'taxa' => $viatura->taxaOcupacao(30)];

                //parada: nunca foi usada ou a ultima utilizacao e anterior ao limite
                $ultima = $viatura->ultimaUtilizacao();
                if ($ultima === null || $ultima < $limite) {
                    $paradas[] = [
                        'matricula' => $viatura->matricula,
                        'ultima' => $ultima,
                        'dias' => $ultima === null ? null : (int) floor((time() - strtotime($ultima)) / 86400),
                    ];
                }
            }

            $departamentos = requisicao::ocupacaoPorDepartamento(30);
        }

        return $this->render('index', [
            'ocupacao' => $ocupacao,
            'departamentos' => $departamentos,
            'paradas' => $paradas,
            'diasParada' => $diasParada ?? 30,
        ]);
    }

    /**
     * Login action.
     *
     * @return string|Response
     */
    public function actionLogin(): string|Response
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $this->layout = 'blank';

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            //se o user nao pode entrar no backoffice faz logout logo e mostra o erro no form
            if (!Yii::$app->user->can('acederBackoffice')) {
                Yii::$app->user->logout();
                $model->addError('username', 'Não tem permissões para aceder ao back-office.');
            } else {
                return $this->goBack();
            }
        }

        $model->password = '';

        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout(): Response
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }
}
