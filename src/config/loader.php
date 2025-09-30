<?php

function loadModel($modelName){
    require_once(MODEL_PATH . "/{$modelName}.php");
}

function loadView($viewlName, $params = array()){

    if(count($params) > 0){
        foreach($params as $key => $value ){
            if(strlen($key) > 0){
                ${$key} = $value; // criando uma variavel com o nome da $key
            }
        }
    }
    require_once(VIEW_PATH . "/{$viewlName}.php");
}

function loadTemplateView($viewlName, $params = array()){

    if(count($params) > 0){
        foreach($params as $key => $value ){
            if(strlen($key) > 0){
                ${$key} = $value; // criando uma variavel com o nome da $key
            }
        }
    }
    require_once(TEMPLATE_PATH . "/header.php");
    require_once(TEMPLATE_PATH . "/menu.php");
    require_once(VIEW_PATH . "/{$viewlName}.php");
    require_once(TEMPLATE_PATH . "/footer.php");
}
