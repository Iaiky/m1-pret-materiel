<?php
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

// échappe un tecte avant affichage dans une page HTML
function e(?string $texte): string {
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat() {}

function url() {}

function vue($gabarit, $donnees, $titre) {
    extract($donnees, EXTR_SKIP);

    ob_start();
    require __DIR__ .'/../templates/'. $gabarit;
    $contenu = ob_get_clean();

    require __DIR__ . '/../templates/layout.php';
}

function refiriger() {}

function erreur(int $code, string  $message): void {
    http_response_code($code);
    echo $message;
    exit;
}
