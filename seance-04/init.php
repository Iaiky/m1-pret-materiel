<?php
require __DIR__ . '/config/config.php';
require __DIR__ . '/app/autoload.php';

use App\Core\Database;
use App\Models\Equipement;

$pdo = Database::connexion();
$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));

$nb = count(Equipement::tous());
echo "Base créée : $nb équipements\n";
