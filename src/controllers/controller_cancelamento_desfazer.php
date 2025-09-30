<?php
session_start();
requireValidSession();// validando sessao

$CpfClienteMonitoria = (int) $_GET['update'];

if($CpfClienteMonitoria > 1 ){
 
    $consultaCliente = model_consulta_cliente_celesc::pegarDadosConsultaCpf($CpfClienteMonitoria);
    $consultaAtendimentos = model_consulta_atendimentos::pegarDadosAtendimentos($consultaCliente['id_cliente']);
}

if($_POST['desfazer_cancelamento']){// pegando a ação dos botoes
    $botao_apertado = $_POST['desfazer_cancelamento'];

    
}


if($botao_apertado == "cancelamento_desfeito"){// verifica se o botao de registrar_sac foi apertado
    echo("chegou aqui 4");
   
    $dados = [
        "id_cliente"=>model_consulta_cliente_celesc::seguranca($consultaCliente['id_cliente']),
        "id_responsavel"=>model_consulta_cliente_celesc::seguranca($_SESSION['user']->id)
    ];
    $dados2 = [
        "id_cliente"=>model_consulta_cliente_celesc::seguranca($consultaCliente['id_cliente']),
        "id_motivo_cancelamento"=>16,
        "id_motivo_atendimento"=>6,// cancelar cliente
        "telefone_contato"=>"48999999999",
        "responsavel_contato"=>"PROCESSO INTERNO DA OPERAÇÃO",
        "descricao"=>"VENDA REFEITA, EM PROCESSO DE DESFAZER O CANCELAMENTO",
        "id_responsavel_atendimento"=>model_consulta_cliente_celesc::seguranca($_SESSION['user']->id)
    ];
    
     // aqui pegar o motivo do cancelamento
     // se for cidade não cadastrada ir para a fila de sem gravações
     // outro motivo - desfazer cancelamento

     $resultado = model_operacional::desfazer_cancelamento_Operacional($dados);
     
     $desfazerCancelamentoContratos = model_operacional::desfazer_cancelamento_contratos($dados);
    
     $registroSac = model_insert_registro_sac::InsertSACClienteCelesc($dados2);
 

     // se o desfazer cancelamento for por motivo dados do formulario vazio ao consultar cpf - verificar o motivo

     echo("aqui : " . $consultaCliente['descricao_cancelamento']);
     // realize o cancelameto por falta de gravação
     if($consultaCliente['descricao_cancelamento'] == 'dados do formulario vazio ao consultar cpf - verificar o motivo'){
      


        $dados3 = [
            "id_cliente"=>model_consulta_cliente_celesc::seguranca($consultaCliente['id_cliente']),
            "id_motivo_cancelamento"=>21,
            "id_motivo_atendimento"=>6,// cancelar cliente
            "telefone_contato"=>"48999999999",
            "responsavel_contato"=>"PROCESSO INTERNO DA OPERAÇÃO",
            "descricao"=>"CANCELAMENTO POR FALTA DE GRAVAÇÃO NO DRIVE (USO MONITORIA - SISTEMA)",
            "id_responsavel_cancelamento"=>6
    
        ];

        $resultado = model_insert_cancelamentos::InsertCancelamentoClienteCelesc($dados3);

     }


    if($resultado >= 1){
        $erros = ['mensagem'=>'Cancelamento Desfeito com Sucesso'];
    }else{
        $erros = ['mensagem'=>'Erro ao aprovar' . $resultado ];
    }

}


if($_SESSION['user']->cargo ==4 || $_SESSION['user']->cargo ==2 || $_SESSION['user']->cargo ==3 || $_SESSION['user']->cargo ==1 || $_SESSION['user']->cargo ==6){
    loadTemplateView('cancelamento_desfazer',['consultaCliente'=>$consultaCliente,'erros'=>$erros,'consultaAtendimentos'=>$consultaAtendimentos]);
}else{
    loadTemplateView('tela_inicial');
}    
