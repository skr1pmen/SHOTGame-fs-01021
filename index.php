<?php
session_start();

require __DIR__ . "/utils/database.php";
require __DIR__ . "/utils/utils.php";

$route = $_GET['r'] ?? 'home';
$pageDir = __DIR__ . "/view/pages/";
$layoutDir = __DIR__ . "/view/layouts/";
$handlersDir = __DIR__ . "/handlers/";

$layouts = [
    "default" => "default",
    "user" => "default",
    "admin" => "admin"
];

$view = null;
$layout = $layoutDir . "error.php";

foreach ($layouts as $dir => $layoutName) {
    if (is_file($pageDir . "$dir/$route.php")) {
        $view = $pageDir . "$dir/$route.php";
        $layout = $layoutDir . $layoutName . ".php";
        $handlersDir .= $dir;
        break;
    }
}
if (empty($view)) {
    $view = $pageDir . "404.php";
}

ob_start();
if(is_file("$handlersDir/{$route}Handler.php")) {
    require "$handlersDir/{$route}Handler.php";
}
require $view;
$content = ob_get_clean();

require $layout;