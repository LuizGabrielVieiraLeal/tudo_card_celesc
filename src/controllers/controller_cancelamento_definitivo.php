<?php
session_start();
requireValidSession();// validando sessao

$CpfClienteMonitoria = (int) $_GET['update'];

if($CpfClienteMonitoria > 1 ){
    $consultaCliente = model_consulta_cliente_celesc::pegarDadosConsultaCpf(model_consulta_cliente_celesc::seguranca($CpfClienteMonitoria));
    
}

if($_POST['desfazer_cancelamento']){// pegando a ação dos botoes
    $botao_apertado = $_POST['desfazer_cancelamento'];
   
    
}


if($botao_apertado == "cancelamento_desfeito"){// verifica se o botao de registrar_sac foi apertado
    
   
    $dados = [
        "id_cliente"=>model_consulta_cliente_celesc::seguranca($consultaCliente['id_cliente']),
        "id_responsavel"=>model_consulta_cliente_celesc::seguranca($_SESSION['user']->id)
    ];
    $dados2 = [
        "id_cliente"=>model_consulta_cliente_celesc::seguranca($consultaCliente['id_cliente']),
        "id_motivo_cancelamento"=>17,
        "id_motivo_atendimento"=>6,// cancelar cliente
        "telefone_contato"=>"48999999999",
        "responsavel_contato"=>"PROCESSO INTERNO DA OPERAÇÃO",
        "descricao"=>"CANCELAMENTO DEFINITIVO",
        "id_responsavel_atendimento"=>model_consulta_cliente_celesc::seguranca($_SESSION['user']->id)

    ];
    
   
     $resultado = model_operacional::cancelamentoDefinitivo($dados);
     $registroSac = model_insert_registro_sac::InsertSACClienteCelesc($dados2);
  
    if($resultado >= 1){
        $erros = ['mensagem'=>'Cancelamento Definitivo Realizado com Sucesso'];
    }else{
        $erros = ['mensagem'=>'Erro ao aprovar' . $resultado ];
    }

}


if($_SESSION['user']->cargo ==4 || $_SESSION['user']->cargo ==2 || $_SESSION['user']->cargo ==3 || $_SESSION['user']->cargo ==1 || $_SESSION['user']->cargo ==6){
    loadTemplateView('cancelamento_definitivo',['consultaCliente'=>$consultaCliente,'erros'=>$erros]);
}else{
    loadTemplateView('tela_inicial');
}

