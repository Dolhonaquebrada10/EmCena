<?php
/**
 * @var MapasCulturais\App $app
 * @var MapasCulturais\Themes\BaseV2\Theme $this
 */
use MapasCulturais\i;
?>

<vue-final-modal v-model="modalOpen" :classes="['age-verification-modal', 'modal-container']" content-class="modal-content" transition="modal" modal-position="fixed" :modalClasses="['modal-fixed']" :esc-to-close="false" :click-to-close="false">
    <template v-if="modalOpen">
        <div class="modal__header">
            <span class="modal__title"><?php i::_e('Verificação etária') ?></span>
        </div>
        <div class="modal__content scrollbar">
            <template v-if="verified === null">
                <p><?php i::_e('Você tem mais de 14 anos?') ?></p>
            </template>
            <template v-else-if="verified === false">
                <p><?php i::_e('Você ainda não pode acessar este site.') ?></p>
            </template>
        </div>
        <div class="modal__action">
            <div class="grid-12" v-if="verified === null">
                <div class="button button--secondary col-6" @click="deny"><?php i::_e('Não') ?></div>
                <div class="button button--primary col-6" @click="confirm"><?php i::_e('Sim') ?></div>
            </div>
        </div>
    </template>
</vue-final-modal>
