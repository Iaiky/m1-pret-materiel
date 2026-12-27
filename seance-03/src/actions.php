<?php

function action_accueil(){
    vue('accueil.php', [], 'Accueil');
}

function action_liste(){
    require __DIR__ . '/db.php';
    $pdo = connecter();
    $recherche = $_GET['q'] ?? null;
    $stmt = $pdo->prepare('SELECT * FROM equipements where DESIGNATION like ? '); 
    $stmt->execute(['%'.$recherche.'%']);
    $equipements = $stmt->fetchAll();
    vue('liste.php', ['equipements' => $equipements, 'activePage' => 'liste'], 'Equipements'); 
}

function action_detail($parametre){
    echo 'action_detail avec paramètres :'. $parametre;
}

function action_formulaire(){
    echo 'action_formulaire';
}

function action_enregistrer(){
    echo 'action_enregistrer';
}

function action_retour(){
    echo 'action_retour';
}
