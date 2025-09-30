<?php
session_start();
requireValidSession();// validando sessao

// pega a relação de vendas pendentes da aprovação para a monitoria
$relacao_vendas_pendentes_arpovacao = model_monitoria::relacao_vendas_pendentes_tratamento();
 



 
 if($_SESSION['user']->cargo != 1 or $_SESSION['user']->cargo !=5 ){
    loadTemplateView('vendas_pendentes_aprovacao',['relacao_vendas_pendentes_arpovacao'=>$relacao_vendas_pendentes_arpovacao]);
}else{
    loadTemplateView('tela_inicial');
}






?>