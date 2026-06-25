<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

define("WEBROOT", "http://localhost:8000/");
define("ROOT", dirname(__DIR__)); // remonte d'un niveau depuis public/
require_once ROOT . "/env.php";
// Parse l'URL propre : /client/liste → controller=client, action=liste
$uri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$segments = explode('/', $uri);

$_REQUEST['controller'] = $segments[0] !== '' ? $segments[0] : 'tache';
$_REQUEST['action']     = $segments[1] ?? 'liste';
$_REQUEST['id']         = $segments[2] ?? null;


require_once ROOT . "/config/helper.php";
require_once ROOT . "/config/validator.php";
require_once ROOT . "/router/router.php";






//define('WEBROOT','http://localhost:8000/');
//require_once __DIR__ . '/other/header.php';
//
//$page = 'liste';
//if(isset($_GET['page'])){
//    $page = $_GET['page'];
//}
//
//if($page == 'liste'){
//    require_once __DIR__ . "/view/liste.php";
//}elseif($page == 'ajout'){
//    require_once __DIR__ . "/view/ajout.php";
//}