<?php

//date_default_timezone_set('America/Sao_Paulo');
//setlocale(LC_TIME, 'pt_BR', 'pt_BR.uft-8', 'portuguese');

// Constantes gerais
//define('DAILY_TIME', 60 * 60 * 8);

// Pastas
define('MODEL_PATH', realpath(dirname(__FILE__) . '/../models'));
define('VIEW_PATH' , realpath(dirname(__FILE__) . '/../views'));
define('TEMPLATE_PATH' , realpath(dirname(__FILE__) . '/../views/template'));
define('CONTROLLER_PATH' , realpath(dirname(__FILE__) . '/../controllers'));
define('EXCEPTION_PATH' , realpath(dirname(__FILE__) . '/../exceptions'));




// arquivos
require_once(realpath(dirname(__FILE__) . '/database.php'));
require_once(realpath(dirname(__FILE__) . '/loader.php'));
require_once(realpath(dirname(__FILE__) . '/session.php'));

// exceções
foreach (glob(EXCEPTION_PATH . '/*.php') as $filename)
    require_once($filename);

// models
require_once(realpath(MODEL_PATH . '/Model.php'));
foreach (glob(MODEL_PATH . '/*.php') as $filename) {
    if (basename($filename) !== 'Model.php')
        require_once($filename);
}
?>