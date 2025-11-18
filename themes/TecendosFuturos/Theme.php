<?php
namespace TecendosFuturos;

use MapasCulturais\App;
use MapasCulturais\i;

class Theme extends \MapasCulturais\Themes\BaseV2\Theme {

    static function getThemeFolder() {
        return __DIR__;
    }

    function _init() {
        parent::_init();

        $app = App::i();

        $app->hook('GET(site.sobre)', function() {
            /** @var App $this */
            $this->render('sobre', []);
        });

        /* ALTERA OS TÍTULOS DAS PÁGINAS */
        $app->hook('view.title(site.sobre)', function(&$title) {
            $title = i::__('Sobre o projeto');
        });

        $app->hook('template(<<*>>.<<*>>.mc-header-menu-projects):after', function() use($app) {
        ?>
            <li>
                <a href="<?= $app->createUrl('site', 'sobre') ?>" class="mc-header-menu--item sobre">
                    <span class="icon"> <mc-icon name="sobre"> </span>
                    <p class="label"> <?php i::_e('Sobre') ?> </p>
                </a>
            </li>
        <?php
        });

        $app->hook('template(<<*>>.<<*>>.mc-header-menu-user):after', function() use($app) {
            /** @var App $this */
        ?>
            <img class="main-header__advisory-14" src="<?php $this->asset('img/advisory-14.png') ?>" alt="Site restrito a maiores de 14 anos" v-tooltip="'Site restrito a maiores de 14 anos'">
        <?php
        });

        $app->hook('component(mc-icon).iconset', function(&$iconset) {
            $iconset['sobre'] = 'entypo:info';
        });
    }
}
