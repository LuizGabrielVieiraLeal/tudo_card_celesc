<?php
session_start();
requireValidSession();// validando sessao


 
 // pegar lista de equipes
$equipes = model_operacional::relacaoSupervisores();
$motivosPendencias = model_pendencias::motivosDeSupervisao();


if($_POST['cadastrar_meta']){
    $botao_apertado = $_POST['cadastrar_meta'];
}


// pegando supervisor

    $supervisor = $_POST['supervisor'];

// pegando o motivo de cancelamento

    $motivo_cancelamento = $_POST['motivo_cancelamento'];
  


if($botao_apertado == "consultaa"){
   // pega a relação de vendas pendentes da aprovação para a supervisao
        //$relacao_vendas_pendentes_arpovacao = model_pendencias::relacao_vendas_pendentes_tratamento_supervior();
        $relacao_vendas_pendentes_arpovacao = model_pendencias::relacao_vendas_pendentes_tratamento_superviorComIds($supervisor,$motivo_cancelamento);

}    



if($_SESSION['user']->cargo != 6 or $_SESSION['user']->cargo !=5 ){
    loadTemplateView('pendencias',['relacao_vendas_pendentes_arpovacao'=>$relacao_vendas_pendentes_arpovacao,'equipes'=>$equipes,'motivosPendencias'=>$motivosPendencias]);
}else{
    loadTemplateView('tela_inicial');
}






?>