<?php 
session_start();
requireValidSession();// validando sessao







if($_SESSION['user']->cargo ==4 ){
    loadTemplateView('nf_notas_individual_rede');
}else{
    loadTemplateView('tela_inicial');
}
   
  

?>