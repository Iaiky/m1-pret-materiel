<?php
require __DIR__ . '/db.php';
$pdo = connecter();
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titrePage ?? 'pret-materiel') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <header class="border-bottom border-1 fixed-top z-menu">
        <nav class="navbar navbar-expand-lg ">
            <div class="container">
                <a class="navbar-brand" href="#">Prêt de matériel</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
                    <ul class="navbar-nav">
                        <li class="nav-item"><a class="nav-link <?= e($activePage === "liste" ? 'active' : '') ?>" aria-current="page" href="liste.php">Équipements</a></li>
                        <li class="nav-item"><a class="nav-link <?= e($activePage === "formulaire" ? 'active' : '') ?>" aria-current="page" href="formulaire.php">Nouveau prêt</a></li>
                    </ul>
                    <button
                        type="button"
                        class="btn btn-outline-secondary btn-sm"
                        id="themeToggle"
                    >
                        🌙 Mode sombre
                    </button>
                </div>
                
            </div>
        </nav>
    </header>