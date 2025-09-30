<?php 
session_start();

if(!isset($_SESSION['user'])) {
    $result = ModelUser::findByLoginUser($_GET['login_user']);
    $_SESSION['user'] = new ModelUser($result['id']);
}

requireValidSession();

if($_POST['nova_senha'] &&$confirma_senha = $_POST['confirme_senha']) {
    $nova_senha = $_POST['nova_senha'];
    $confirma_senha = $_POST['confirme_senha'];

    if(strlen($nova_senha)>=8){
        if($nova_senha === $confirma_senha){
            //salvar a nova senha
            $senhaCadastrar = password_hash($nova_senha, PASSWORD_DEFAULT);
            $retorno = ModelUser::atualizarSenha($_SESSION['user']->id, $senhaCadastrar);
            header("Location: controller_tela_inicial.php");// chamando o layout do sistema caso consiga logar
        }else{
            $erros = ['mensagem'=>'Campo Nova Senha e Confirme a senha devem ser iguais!'];  
        }
    }else{
        $erros = ['mensagem'=>'Seu password deve conter no minimo 8 caracteres!'];
    }
}

loadTemplateView('trocar_senha',["dados"=>$dados,'erros'=>$erros]);
