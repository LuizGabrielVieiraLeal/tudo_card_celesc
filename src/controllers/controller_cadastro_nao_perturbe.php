<?php 
session_start();
requireValidSession();// validando sessao

if($_POST['cpf']){
    $cpf = $_POST['cpf'];
}

if($_POST['registro_nao_perturbe']){
    $botao_apertado = $_POST['registro_nao_perturbe'];
    
}


    if($botao_apertado =='registro'){// se clicar em registrar nao perturbe faça

    
        if(strlen($cpf)==11){
        
          
            if(strlen($_POST['nome_cliente'])>6 ){// se o nome do cliente for maior que 6
                $nome_cliente = $_POST['nome_cliente'];

                if(strlen($_POST['telefone_contato'])==15){// se o telefone de contato foi registrado
                    $telefone_contato = $_POST['telefone_contato'];
                    if(strlen($_POST['nome_contato'])>6 ){// se o nome de contato for maior que 6
                        $nome_contato = $_POST['nome_contato'];

                        
                        if(strlen($_POST['observacoes_gerais'])>10 ){
                            $observacoes_gerais = $_POST['observacoes_gerais'];
                            $id_responsavel_cadastro = $_SESSION['user']->id;
            
                            // montando array
            
                            $dados = [
                                
                                "cpf"=>model_consulta_cliente_celesc::seguranca($cpf),
                                "nome_cliente"=>model_consulta_cliente_celesc::seguranca($nome_cliente),
                                "telefone_contato"=>model_consulta_cliente_celesc::seguranca($telefone_contato),
                                "responsavel_contato"=>model_consulta_cliente_celesc::seguranca($nome_contato),
                                "descricao"=>model_consulta_cliente_celesc::seguranca($observacoes_gerais),
                                "id_responsavel_cadastro"=>model_consulta_cliente_celesc::seguranca($id_responsavel_cadastro)
            
                            ];

                            $resultado = model_insert_nao_perturbe::InsertNaoPerturbeClienteCelesc($dados);
                        
    
    
                            if(gettype($resultado)=="integer"){
                                $erros = ['sucesso'=>'Não Perturbe Regisrado com Sucesso!'];    
                                
                            }else{

                                $duplique = "Duplicate";
                                $pos = strpos( $resultado, $duplique );
                                if($pos !== false){
                                    $erros = ['mensagem'=>'Esse CPF já consta como Cadastrado : ' . $cpf];
                                }else{
                                    $erros = ['mensagem'=>$resultado];
                                }
                                    
                            }
            
            
            
                        }else{
                                    
                            $erros = ['mensagem'=>'Favor Registrar Detalhadamente o Atendimento de Não Perturbe'];    
                        }
                        

                    }else{
                        $erros = ['mensagem'=>'Favor Registrar o Nome e Sobrenome da Pessoa que Ligou!'];
                    }
                }else{
                            
                    $erros = ['mensagem'=>'O Telefone de Contato não Foi Preenchido Corretamente!'];
                
                } 
            }else{
                $erros = ['mensagem'=>'Favor Registrar o Nome e Sobrenome do Cliente!'];        
            }      
        }else{
            $erros = ['mensagem'=>'Preencha o Campo CPF Corretamente!'];    
        }
    }





loadTemplateView('registrar_nao_perturbe',['erros'=>$erros]);