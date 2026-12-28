<?php
// return [
//     ['GET',  '#^/$#',                       'action_accueil'],
//     ['GET',  '#^/equipements$#',            'action_liste'],
//     ['GET',  '#^/equipements/([0-9]+)$#',      'action_detail'],
//     ['GET',  '#^/prets/nouveau$#',          'action_formulaire'],
//     ['POST', '#^/prets/nouveau$#',          'action_enregistrer'],
//     ['POST', '#^/prets/([0-9]+)/retour$#',     'action_retour'],
//     ['GET', '#^/prets/([0-9]+)/retour$#',     'action_dateRetourEffective'],
// ];

$routes = [
    'GET' => [
        '/' => 'action_accueil',
        '/equipements' => 'liste_equipements',
        '/equipements/{id}' => 'detail_equipement',
        '/prets/nouveau' => 'action_formulaire',
        '/prets/{id}/retour' => 'liste_equipemeaction_dateRetourEffectivents',
    ],
    'POST' => [
        '/prets/nouveau' => 'action_enregistrer',
        '/prets/{id}/retour' => 'action_retour',
    ],
];