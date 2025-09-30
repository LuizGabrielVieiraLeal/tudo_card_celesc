<?php 


session_start();
requireValidSession();// validando sessao

$users = User::get();


// formatando a data de admisão

foreach($users as $user){
    $user->start_date = (new DateTime($user->start_date))->format('d/m/Y');
    if($user->end_date){
        $user->end_date = (new DateTime($user->end_date))->format('d/m/Y');
    }
}

if($_SESSION['user']->cargo ==4 or $_SESSION['user']->cargo ==2 ){
    loadTemplateView('gestao_users',['users'=>$users]);
}else{
    loadTemplateView('tela_inicial');
}





?>