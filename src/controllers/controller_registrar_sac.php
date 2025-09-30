<?php 
session_start();
requireValidSession();// validando sessao

if($_POST['cpf']){
    $cpf = $_POST['cpf'];
}
if($_POST['unidade_consumidora']){
    $uc = $_POST['unidade_consumidora'];
}

if(strlen($cpf)==11){
    $consultaCliente = model_consulta_cliente_celesc::pegarDadosConsultaCpf($cpf);
} 

if(strlen($uc)>=5 && strlen($uc)<=10){
    $consultaCliente = model_consulta_cliente_celesc::pegarDadosConsultaUc($uc);
    
}

if($_POST['consulta_registro_sac']){// pegando a ação dos botoes
    $botao_apertado = $_POST['consulta_registro_sac'];
   // echo("valor botao apertado :".$botao_apertado);
    
}

$relacaoMotivosAtendimentos = model_motivo_atendimentos::pegarDadosMotivosCancelamentos();

// procedimento para registar SAC

if($consultaCliente->id_cliente){// verifica se existe id_cliente
    $id_cliente = $consultaCliente->id_cliente;
    
   
   if($_POST['motivo_atendimento']){// verifica o motivo do contato
        $motivo_atendimento = $_POST['motivo_atendimento'];
        


        if($botao_apertado == "registrar_sac"){// verifica se o botao de registrar_sac foi apertado
            if(strlen($_POST['telefone_contato'])==15){// se o telefone de contato foi registrado
                $telefone_contato = $_POST['telefone_contato'];
                
                

                if(strlen($_POST['nome_contato'])>6 ){// se o nome de contato for maior que 6
                    $nome_contato = $_POST['nome_contato'];
                   
                    
                                    
                    if(strlen($_POST['observacoes_gerais'])>6 ){
                        $observacoes_gerais = $_POST['observacoes_gerais'];
                        $id_responsavel_atendimento = $_SESSION['user']->id;
                       
                        
                        $dados = [
                            "id_cliente"=>model_consulta_cliente_celesc::seguranca($id_cliente),
                            "id_motivo_cancelamento"=>0,// não gerou cancelamento
                            "id_motivo_atendimento"=>model_consulta_cliente_celesc::seguranca($motivo_atendimento),// cancelar cliente
                            "telefone_contato"=>model_consulta_cliente_celesc::seguranca($telefone_contato),
                            "responsavel_contato"=>model_consulta_cliente_celesc::seguranca($nome_contato),
                            "descricao"=>model_consulta_cliente_celesc::seguranca($observacoes_gerais),
                            "id_responsavel_atendimento"=>model_consulta_cliente_celesc::seguranca($id_responsavel_atendimento)
                        ];

                        
                        $resultado = model_insert_registro_sac::InsertSACClienteCelesc($dados);
                        
    
    
                        if(gettype($resultado)=="integer"){
                            $erros = ['sucesso'=>'SAC Regisrado com Sucesso!'];    
                            
                        }else{
                            $erros = ['mensagem'=>$resultado];    
                        }

                        

                        
                        
                        
                    }else{
                        
                        $erros = ['mensagem'=>'Favor Registrar Detalhadamente o SAC ou Cancelamento'];  
                          
                    }    
                }else{
                    $erros = ['mensagem'=>'Favor Registrar o Nome e Sobrenome da Pessoa que Ligou!'];
                    
                }

            }else{
                
                $erros = ['mensagem'=>'O Telefone de Contato não Foi Preenchido Corretamente!'];
                
                   
            }
        }
   }
}




loadTemplateView('registrar_sac',['consultaCliente'=>$consultaCliente,'relacaoMotivosAtendimentos'=>$relacaoMotivosAtendimentos,
'erros'=>$erros]);
   
  

?>