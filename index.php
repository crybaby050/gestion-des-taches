<?php

define('WEBROOT','http://localhost:8000/');
require_once __DIR__ . '/other/header.php';

$page = 'liste';
if(isset($_GET['page'])){
    $page = $_GET['page'];
}

if($page == 'liste'){
    require_once __DIR__ . "/view/liste.php";
}elseif($page == 'ajout'){
    require_once __DIR__ . "/view/ajout.php";
}