<?php
ob_start();

loadModel("Login");
session_start();
$exception = null;

if(count($_POST) > 0) {
    $login = new Login($_POST); // se tiver login e password passará pra ca
    
    try{
       if($_POST['password'] =='123456'){
            // chamar tela de troca de senha
            header("Location: controller_login_trocar_senha.php?login_user=" . $_POST['login_user']);// trocar a senha
            exit;
       }else{
            $user =  $login-> checkLogin();
            $_SESSION['user'] = $user;
            header("Location: controller_tela_inicial.php");// chamando o layout do sistema caso consiga logar
            exit;
       }
       
    }catch(AppException $e){
        $exception = $e;
    }
}

loadView("login",$_POST + ['exception' => $exception]);// carregando os dados já preenchidos
ob_end_flush();
