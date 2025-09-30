<?php
session_start();
requireValidSession();// validando sessao

$CpfClienteMonitoria = (int) $_GET['update'];

if($CpfClienteMonitoria > 1 ){
    $consultaCliente = model_consulta_cliente_celesc::pegarDadosConsultaCpf(model_consulta_cliente_celesc::seguranca($CpfClienteMonitoria));
}

if($_POST['consulta_registro_aprovar']){// pegando a ação dos botoes
    $botao_apertado = $_POST['consulta_registro_aprovar'];
   
    
}


if($botao_apertado == "aprovar"){// verifica se o botao de registrar_sac foi apertado
    
   
    $dados = [
        "id_cliente"=>model_consulta_cliente_celesc::seguranca($consultaCliente['id_cliente']),
        "id_responsavel"=>model_consulta_cliente_celesc::seguranca($_SESSION['user']->id)
    ];

    $resultado = model_monitoria::InsertVendaAprovadaEnelSP($dados);

    if($resultado > 1){
        $erros = ['mensagem'=>'Venda Aprovada com Sucesso'];
    }else{
        $erros = ['mensagem'=>'Erro ao aprovar' . $resultado ];
    }

}

if($_SESSION['user']->cargo ==4 || $_SESSION['user']->cargo ==6 || $_SESSION['user']->cargo ==2 ){
    loadTemplateView('aprovar_clientes',['consultaCliente'=>$consultaCliente,'erros'=>$erros]);       
}else{
    loadTemplateView('tela_inicial');
}


