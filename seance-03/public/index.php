<?php

require_once __DIR__ . '/../src/router.php';
$routes = require_once __DIR__ . '/../src/routes.php';
require_once __DIR__ . '/../src/actions.php';
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/config.php';


// avant text/plain cganger en text/html
header('Content-Type: text/html; charset=UTF-8');

$methode = $_SERVER['REQUEST_METHOD'];
// echo 'URI      : ' . $_SERVER['REQUEST_URI'] . "\n";
$chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ;
// echo 'Requête  : ' . ($_SERVER['QUERY_STRING'] ?? '') . "\n";

repartir($methode, $chemin, $routes);