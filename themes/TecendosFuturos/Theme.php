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
    }
}
