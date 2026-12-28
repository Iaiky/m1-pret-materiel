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

function classe_etat(string $etat): string
{
    return match (strtolower(trim($etat))) {
        'disponible' => 'Disponible',
        'emprunté', 'emprunte' => 'Prêté',
        'en panne', 'panne' => 'En panne',
        default => 'etat-inconnu',
    };
}

function url(string $chemin = ''): string {

    return '/' . ltrim($chemin, '/');
}

function vue($gabarit, $donnees, $titre) {
    extract($donnees, EXTR_SKIP);

    ob_start();
    require __DIR__ .'/../templates/'. $gabarit;
    $contenu = ob_get_clean();

    require __DIR__ . '/../templates/layout.php';
}

function rediriger(string $chemin): never {
    header('Location: ' . url($chemin));
    exit;
}

function erreur(int $code, string  $message): void {
    http_response_code($code);
    vue('/erreur.php', [
        'code' => $code,
        'message' => $message,
    ], "Erreur $code");
}

function motif_route(string $route): string
{
    // Échappe les caractères spéciaux de la route, comme les slashs.
    $motif = preg_quote($route, '#');

    // Remplace le paramètre échappé {nom} par un groupe nommé.
    $motif = preg_replace_callback(
        '/\\\\\{([a-zA-Z_][a-zA-Z0-9_]*)\\\\\}/',
        fn ($correspondance) => '(?P<' . $correspondance[1] . '>[^/]+)',
        $motif
    );

    return '#^' . $motif . '$#';
}