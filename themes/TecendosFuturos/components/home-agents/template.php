<?php
/**
 * @var MapasCulturais\App $app
 * @var MapasCulturais\Themes\BaseV2\Theme $this
 */

use MapasCulturais\i;

$this->import('
	entity-card
	mc-avatar
');
?>
<div class="home-opportunities home-agents">
	<div class="home-opportunities__header">
		<div class="home-opportunities__header title">
			<label> <?= $this->text('title', i::__('Agentes em Cena'))?> </label>
		</div>
		<div class="home-opportunities__header description">
			<p><?= $this->text('description', i::__('Quem vive a cultura no território faz dela caminho, voz e transformação.'))?></p>
			<p><?= $this->text('description', i::__('Cadastre-se e faça parte dessa rede que conecta o Brasil pela cultura.'))?></p>
		</div>
	</div>
	<div class="home-opportunities__content">
		<div v-if="agents.length <= 2" :class="['home-opportunities__cards', {'home-opportunities__cards--column': agents.length==2}]" >
			<entity-card  v-for="agent in agents" :entity="agent" portrait slice-description ></entity-card>
		</div>
		<div v-if="agents.length > 2" class="home-opportunities__content cards">
			<carousel :settings="settings" :breakpoints="breakpoints">
				<slide v-for="agent in agents" :key="agent.id">
					<entity-card :entity="agent" portrait slice-description></entity-card>
				</slide>
				<template v-if="agents.length > 1" #addons>
					<div class="actions">
						<navigation :slideWidth="368" />
					</div>
				</template>
			</carousel>
		</div>

		<span v-if="agents.length === 0" class="semibold">
            <?= i::__('Nenhum agente foi encontrado.') ?>
        </span>
	</div>
</div>

<div class="home-agents__after">
	<img src="<?php $this->asset('img/agents-bottom.jpg') ?>" alt="" aria-hidden="true" height="65" width="1440">
</div>