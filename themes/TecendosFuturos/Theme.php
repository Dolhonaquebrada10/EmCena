<?php
namespace TecendosFuturos;

use MapasCulturais\App;


// class Theme extends \Subsite\Theme {
class Theme extends \MapasCulturais\Themes\BaseV2\Theme {
 
    static function getThemeFolder() {
        return __DIR__;
    }

    function _init() {
        parent::_init();

        $app = App::i();

          // Insere o menu sobre no header
        $app->hook('template(<<*>>.<<*>>.mc-header-menu-opportunity):before', function() {
            $this->part('mc-header-menu-');
        });
        
    }
}