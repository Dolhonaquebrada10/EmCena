<?php

$queryParams =  [
    '@order' => 'createTimestamp DESC',
    '@select' => 'id,name,shortDescription,files.avatar,location,terms,seals,singleUrl',
];
$queryParams = array_merge($queryParams, (array) $app->config['home.agents.filter']);
$queryAgents = new MapasCulturais\ApiQuery(MapasCulturais\Entities\Agent::class, $queryParams);

$this->jsObject['home']['agents'] =[
    'agents' => $queryAgents->getFindResult(),
];
