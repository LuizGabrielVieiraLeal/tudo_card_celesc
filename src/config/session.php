<?php

function requireValidSession(){
    $user = $_SESSION['user'];
    if(!isset($user)){// se não estiver logado faça o redirecionamento

            header('Location: login.php');
            exit();
    }
}