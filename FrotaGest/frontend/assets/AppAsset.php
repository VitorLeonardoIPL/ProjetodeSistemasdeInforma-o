<?php

/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

declare(strict_types=1);

namespace frontend\assets;

use yii\bootstrap5\BootstrapAsset;
use yii\web\AssetBundle;
use yii\web\YiiAsset;

/**
 * Main frontend application asset bundle.
 */
class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    //css de todas as paginas, a ordem conta
    public $css = [
        //fontes do template (Lato e Montserrat) do Google Fonts
        'https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,400;0,700;0,900;1,400;1,700;1,900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap',
        //icones do Font Awesome
        'https://use.fontawesome.com/releases/v5.15.4/css/all.css',
        //icones do Bootstrap
        'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css',
        //animacoes quando os elementos aparecem
        'lib/animate/animate.min.css',
        //css do carrossel
        'lib/owlcarousel/assets/owl.carousel.min.css',
        //css principal do template Cental
        'css/style.css',
        //o meu css fica no fim para passar por cima do template
        'css/site.css',
    ];

//js carregado no fim da pagina
//jQuery e Bootstrap ja vem no $depends
    public $js = [
        //animacao ao fazer scroll
        'lib/wow/wow.min.js',
        //movimento suave (botao de voltar ao topo)
        'lib/easing/easing.min.js',
        //ve quando um elemento aparece no ecra
        'lib/waypoints/waypoints.min.js',
        //carrossel das viaturas
        'lib/owlcarousel/owl.carousel.min.js',
        //js do template que liga o spinner, o carrossel, etc
        'js/main.js',
    ];
    public $depends = [
        YiiAsset::class,
        BootstrapAsset::class,
    ];
}
