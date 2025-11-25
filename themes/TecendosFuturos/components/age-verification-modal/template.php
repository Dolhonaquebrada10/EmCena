<?php
/**
 * @var MapasCulturais\App $app
 * @var MapasCulturais\Themes\BaseV2\Theme $this
 */
use MapasCulturais\i;
?>

<vue-final-modal v-model="modalOpen" :classes="['age-verification-modal', 'modal-container']" content-class="modal-content" transition="modal" modal-position="fixed" :modalClasses="['modal-fixed']" :esc-to-close="false" :click-to-close="false">
    <template v-if="modalOpen">
        <div class="modal__content scrollbar">
            <img src="<?php $this->asset('img/logo.png') ?>" alt="<?= $app->siteName ?>">
            <template v-if="verified === null">
                <p>Em conformidade com o ECA DIGITAL (Estatuto Digital da Criança e do Adolescente, Lei nº <a href="https://www.planalto.gov.br/ccivil_03/_ato2023-2026/2025/lei/L15211.htm" target="_blank">15.211/2025</a>) para a sua proteção, informamos que apenas maiores de 14 anos devem ter cadastro e acesso a essa plataforma</p>
                <p><strong>Você tem 14 anos ou mais?</strong></p>
            </template>
            <template v-else-if="verified === false">
                <p>Esta plataforma não é recomendada para você 😁.</p>
            </template>
        </div>
        <div class="modal__action" v-if="verified === null">
            <div class="grid-12">
                <div class="button button--secondary col-6" @click="deny"><?php i::_e('Não') ?></div>
                <div class="button button--primary col-6" @click="confirm"><?php i::_e('Sim') ?></div>
            </div>
        </div>
    </template>
</vue-final-modal>
