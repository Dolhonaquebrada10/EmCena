<?php
/**
 * @var MapasCulturais\App $app
 * @var MapasCulturais\Themes\BaseV2\Theme $this
 */

$this->import('
    home-agents
    home-developers
    home-entities
    home-feature
    home-header
    home-map
    home-register
');
?>
<home-header></home-header>
<home-agents></home-agents>
<home-entities style="--mc-home-entities-bg: url('<?php $this->asset('img/fundo-branco.jpg') ?>')"></home-entities>
<home-feature></home-feature>
<home-register></home-register>
<home-map></home-map>
<home-developers></home-developers>
