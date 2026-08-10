<?php
require_once __DIR__.'/controller/detteController.php';
require_once __DIR__.'/controller/venteController.php';

$uri= parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
switch($uri){

case'/dette':
    afficherDette();
    break;
    case'/vente':
        afficherVente();
        break;
default:
break;
};