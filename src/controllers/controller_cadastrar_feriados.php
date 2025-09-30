<?php
session_start();
requireValidSession();// validando sessao



if($_POST['mes_ano']){
    $ano = substr($_POST['mes_ano'], -7,4);
    $mes = substr($_POST['mes_ano'], -2,2);

    $feriadosCadastrados = model_cosulta_feriados_cadastrados::FeriadosCadastrados($ano,$mes);

}  

if($_POST['cadastrar_feriado']){
    $botao_apertado = $_POST['cadastrar_feriado'];
}

    if($botao_apertado == "cadastrar_feriado"){// verifica se o botao de cadastrar feriado foi apertado
        if(strlen($_POST['data_cad_feriado'])==10){// se o ano-mes foi preenchido corretamente
            $data_cad_feriado = $_POST['data_cad_feriado'];

            if(strlen($_POST['descricao'])>6){// se o ano-mes foi preenchido corretamente
                $descricao = $_POST['descricao'];
                $id_responsavel_atendimento = $_SESSION['user']->id;

                $dados = [
                    "data_cad_feriado"=>model_consulta_cliente_celesc::seguranca($data_cad_feriado),
                    "descricao"=>model_consulta_cliente_celesc::seguranca($descricao),
                    "id_responsavel_atendimento"=>model_consulta_cliente_celesc::seguranca($id_responsavel_atendimento)
                ];
                
                $resultado = model_insert_feriados::InsertCadastroFeriadoClienteCelesc($dados);
                        
    
    
                        if(gettype($resultado)=="integer"){
                            $erros = ['sucesso'=>'Feriado Cadastrado com Sucesso!'];    
                            
                        }else{
                            $erros = ['mensagem'=>$resultado];    
                        }

    
            }else{
               
                
                $erros = ['mensagem'=>'O Campo Descrição do Dia não Foi Preenchido Corretamente deve ter no minimo 6 caracteres!'];
                
                
            }

        }else{
           
            
            $erros = ['mensagem'=>'O Campo Data de Feriado não Foi Preenchido Corretamente!'];
            
            
        }
    
    }

    if($_SESSION['user']->cargo ==4 || $_SESSION['user']->cargo ==2 || $_SESSION['user']->cargo ==3){
        loadTemplateView('cadastrar_feriados',['feriadosCadastrados'=>$feriadosCadastrados,'erros'=>$erros]);
    }else{
        loadTemplateView('tela_inicial');
    }










?>