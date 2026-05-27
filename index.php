<?php

/* include config */
include_once '_config.php';

MyAutoload::start();

// Si 'r' n'est pas défini, on lit l'URL pour garder des routes propres.
$request = trim($_GET['r'] ?? '', '/');
if ($request === '') {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $base = rtrim(BASE_URL, '/');
    if ($base !== '' && $base !== '/' && strpos($path, $base) === 0) {
        $path = substr($path, strlen($base));
    }
    $request = trim($path ?? '', '/');
}
if ($request === '') {
    $request = 'accueil';
}

// Délègue toute la logique au routeur
$routeur = new Routeur($request);
$routeur->renderController();
