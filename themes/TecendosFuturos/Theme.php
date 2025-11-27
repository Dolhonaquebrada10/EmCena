<?php
namespace TecendosFuturos;

use MapasCulturais\App;
use MapasCulturais\i;

class Theme extends \MapasCulturais\Themes\BaseV2\Theme {

    static $requiredAgentFields = [
        'dataDeNascimento',
    ];

    static function getThemeFolder() {
        return __DIR__;
    }

    function _init() {
        parent::_init();

        $self = $this;
        $app = App::i();


        $app->hook('GET(agent.edit):before', function () use($self) {
            /** @var Controllers\Agent $this */

            $self->agentRequiredProperties(self::$requiredAgentFields);
        });

        $app->hook('PUT(agent.single):before', function () use($self) {
            /** @var Controllers\Agent $this */
            $self->agentRequiredProperties(self::$requiredAgentFields);
        });

        /* ALTERA O TIPO DE REQUISIÇÃO DO SALVAMENTO DE ESPAÇOS PARA PUT */
        $app->hook('view(agent.edit).updateMethod', function(&$update_method) {
            $update_method = 'PUT';
        });

        $app->hook('entity(Agent).validationErrors', function (&$errors) {
            /** @var Entities\Agent $this */
            $app = App::i();
            
            if($this->isNew() || $app->user->is('admin')) {
               return; 
            }

            foreach(self::$requiredAgentFields as $field) {
                if(!$this->$field && !isset($errors[$field])) {
                    $errors[$field] = [i::__('campo obrigatório')];
                }

                $date = trim((string)$this->dataDeNascimento);
                $birth = \DateTime::createFromFormat('Y-m-d', $date);
                $erros_data = \DateTime::getLastErrors();

                if (!$birth || $erros_data['warning_count'] > 0 || $erros_data['error_count'] > 0) {
                    $errors['dataDeNascimento'] = [i::__('A data de nascimento é obrigatória')];
                    return;
                }

                $now = new \DateTime();
                $age = $now->diff($birth)->y;

                if ($age < 14) {
                    $errors['dataDeNascimento'] = [
                        i::__('Você deve ter pelo menos 14 anos para se cadastrar.')
                    ];
                } 

            }
           
        });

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

        // Hook para adicionar campo de licença de vídeos após a seção de vídeos na edit
        $app->hook('template(agent.edit.entity-gallery-video):begin', function() {
            $this->part('video-license-field');
        });

        // Hook para adicionar campo de licença de galeria após a seção de galeria na edit
        $app->hook('template(agent.edit.entity-gallery):begin', function() {
            $this->part('gallery-license-field');
        });

        // Hook para exibir licença de vídeos na single (visualização)
        $app->hook('template(agent.single.entity-gallery-video-title):before', function() {
            $this->part('video-license-data');
        });

        // Hook para exibir licença de galeria na single (visualização)
        $app->hook('template(agent.single.entity-gallery-title):before', function() {
            $this->part('gallery-license-data');
        });
    }

    function register() {
        $options_license = [
            'CC BY: Permite o uso de qualquer forma, desde que o autor seja creditado' => i::__('CC BY: Permite o uso de qualquer forma, desde que o autor seja creditado.'),
            'CC BY-NC: Permite o uso não comercial, desde que o autor seja creditado' => i::__('CC BY-NC: Permite o uso não comercial, desde que o autor seja creditado.'),
            'CC BY-NC-ND: Permite o uso não comercial e não permite adaptações. A obra deve ser compartilhada integralmente como está' => i::__('CC BY-NC-ND: Permite o uso não comercial e não permite adaptações. A obra deve ser compartilhada integralmente como está.')
        ];

        // Registra metadado de licença de vídeos
        $this->registerAgentMetadata('tecendosfuturos_video_license', [
            'label' => i::__('Licença dos Vídeos'),
            'type' => 'select',
            'options' => $options_license,
        ]);

        // Registra metadado de licença de galeria
        $this->registerAgentMetadata('tecendosfuturos_gallery_license', [
            'label' => i::__('Licença da Galeria de Fotos'),
            'type' => 'select',
            'options' => $options_license,
        ]);
    }

    public function agentRequiredProperties(array $required_metadata) {
        $app = App::i();
        $metadata = $app->getRegisteredMetadata('MapasCulturais\Entities\Agent');
        foreach($metadata as $meta) {
            if(in_array($meta->key, $required_metadata)) {
                $meta->is_required = true;
            }
        }
    }
}
