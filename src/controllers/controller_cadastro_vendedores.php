<?php 
session_start();
requireValidSession();// validando sessao

$operacoes = ModelOperacao::listar();
$equipes = ModelEquipe::listar();

// consultando vendedores
if($_POST['cpf']){
    $cpf = $_POST['cpf'];

   
        $dados_vendedor = model_consulta_vendedores_cadastrados::VendedorCadastrado($cpf);
    
   

}
    // quando for alterar algum dado do vendedor
    if($_POST['tipo_pesquisa']=='alterar'){// se clicar em update
        if(strlen($cpf)==11){
            $alterar_situacao = $_POST['alterar_situacao'];
            $alterar_operacao = $_POST['alterar_operacao'];
            $alterar_equipe = $_POST['alterar_equipe']; 
            $id_responsavel_cadastro = $_SESSION['user']->id;

            $dadosAlterar = [
                                
                "cpf"=>model_consulta_cliente_celesc::seguranca($cpf),
                "alterar_situacao"=>model_consulta_cliente_celesc::seguranca($alterar_situacao),
                "alterar_operacao"=>model_consulta_cliente_celesc::seguranca($alterar_operacao),
                "alterar_equipe"=>model_consulta_cliente_celesc::seguranca($alterar_equipe),
                "id_responsavel_cadastro"=>model_consulta_cliente_celesc::seguranca($id_responsavel_cadastro)

            ];

            $retorno = model_update_vendedor::UpdateCadastroVendedorCelesc($dadosAlterar);
            
           
            if(gettype($retorno)=="integer"){
                $erros = ['sucesso'=>'Dados do Vendedor Alterados com Sucesso!'];    
                
            }else{
                $erros = ['mensagem'=>$retorno];    
            }
            



        }else{
            $erros = ['mensagem'=>'Favor Preencher o CPf Corretamente!'];  
        }
     }

    // quando for cadastrar o vendedor
if($_POST['tipo_pesquisa']=='cadastrar_vendedor'){// se clicar em cadastar

   
    if(strlen($_POST['cadastrar_cpf'])==11){
        $cadastrar_cpf = $_POST['cadastrar_cpf'];
       
       

        if(strlen($_POST['cadastrar_nome_vendedor'])>11){
            $cadastrar_nome_vendedor = $_POST['cadastrar_nome_vendedor'];
            $cadastrar_operacao = $_POST['cadastrar_operacao'];
            $cadastrar_equipe = $_POST['cadastrar_equipe'];
            $id_responsavel_cancelamento = $_SESSION['user']->id;

            $dados = [
                "cadastrar_cpf"=>model_consulta_cliente_celesc::seguranca($cadastrar_cpf),
                "cadastrar_nome_vendedor"=>model_consulta_cliente_celesc::seguranca($cadastrar_nome_vendedor),
                "cadastrar_operacao"=>model_consulta_cliente_celesc::seguranca($cadastrar_operacao),
                "cadastrar_equipe"=>model_consulta_cliente_celesc::seguranca($cadastrar_equipe),
                "id_responsavel_cancelamento"=>model_consulta_cliente_celesc::seguranca($id_responsavel_cancelamento)
                

            ];

            $retorno = model_update_vendedor::CadastroVendedorCelesc($dados);

           

            
            if(gettype($retorno)=="integer"){
                $erros = ['sucesso'=>'Vendedor Cadastrado com Sucesso!'];    
                
          
            }elseif(str_contains($retorno, "unique_cpf")){
                $erros = ['cancelamento_recusado'=>'Vendedor Já Consta como Cadastrado!'];
            
            
            }else{
                $erros = ['mensagem'=>$retorno];    
            }



        }else{
            $erros = ['mensagem'=>'Favor Preencher o Nome do Vendedor Corretamente e Igual ao Obridge!']; 
        }

           
    }else{
        $erros = ['mensagem'=>'Favor Preencher o CPf de Cadastro de Vendedor Corretamente!']; 
   }
}



if($_SESSION['user']->cargo ==4 || $_SESSION['user']->cargo ==2 || $_SESSION['user']->cargo ==3){
    loadTemplateView('cadastro_vendedores',['dados_vendedor'=>$dados_vendedor,'erros'=>$erros, 'operacoes'=>$operacoes, 'equipes'=>$equipes]);
}else{
    loadTemplateView('tela_inicial');
}    

