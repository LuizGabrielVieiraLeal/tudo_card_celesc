<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ERROR | E_PARSE);

require_once("src/config/config.php");

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH)
);

if($uri === '/' || $uri === '' || $uri === '/public/' || $uri === '/public/index.php' || $uri === '/index.php'){
    $uri = '/login.php';
}

  require_once(CONTROLLER_PATH . "/{$uri}");

?>

 

