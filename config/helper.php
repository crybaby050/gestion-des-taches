<?php

function dd($test)
{
    echo "<pre>";
    var_dump($test);
    echo "</pre>";

    die("Yallah bakhna");
}

function loadView(string $view,array $datas=[],string $layout="tache") 
{
    ob_start();
    extract($datas);
    require_once(ROOT."/views/".$view.".php");
    $content=ob_get_clean();
    require_once ROOT."/views/layout/$layout.layout.php";
}

function path(string $controller, string $action, array $params = []): string {
    $url = WEBROOT . urlencode($controller) . "/" . urlencode($action);

    // id devient segment d'URL
    if (isset($params['id']) && $params['id'] !== '' && $params['id'] !== null) {
        $url .= "/" . urlencode($params['id']);
        unset($params['id']);
    }

    // les autres params restent en query string
    if (!empty($params)) {
        $query = http_build_query(array_filter($params, fn($v) => $v !== '' && $v !== null));
        if ($query) {
            $url .= "?" . $query;
        }
    }

    return $url;
}

function redirectTo(string $controller, string $action):void{
    header('Location:'.WEBROOT."?controller=$controller&action=$action");
    exit();

}
function countTable(string $table){
    $sql="SELECT COUNT(*) as total FROM $table";
   return executeSelect($sql,[],true)["total"];
}