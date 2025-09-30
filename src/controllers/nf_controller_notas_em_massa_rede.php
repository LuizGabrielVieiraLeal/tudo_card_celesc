<?php 
session_start();
requireValidSession();// validando sessao


header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");

date_default_timezone_set('America/Sao_Paulo');


if($_POST['quantidade']){
  
  if($_POST['quantidade'] >100){
    $quantidade = 100;
  
  }else{
    
    $quantidade = $_POST['quantidade'];
    
   
  }

}
if($_POST['operacao']){
  $operacao = $_POST['operacao'];

}
if($_POST['tempo_descanso']){
  $tempo_descanso = $_POST['tempo_descanso'];

}



  if($_POST['consulta']== "consulta"){// se clicar em consultar faça

    // empresa ----------------------------------------REDE ASSIST -----------------------------------------------
    if($_POST['empresa'] == 1){
      
        if($operacao == 1){// operação celesc
          if($quantidade>=1){
            // baixando a relação  de clientes para emitir nota

            
            $relacaoClientesEmitirNotasCelesc = model_relacao_nota_fiscal_em_massa_rede::pegarRelacaoNotasMassaRedeAssistCelesc($quantidade,$tempo_descanso);
            
          }else{
            $erros = ['mensagem'=>'A Quantidade de notas precisa ser preenchida Corretamente!'];
          }
    
          if($relacaoClientesEmitirNotasCelesc->vendaId === 0){
            $dados = "sem dados";
          }else{
            $dados = "com dados";  
          }
    
          if($dados == "sem dados"){   // se não tiver dados
            $erros = ['mensagem'=>'Não Existe Clientes Nessa Condição de Tempo!'];  
    
          }else{ // s tiver dados
            
            
            foreach($relacaoClientesEmitirNotasCelesc as $clientes){
            
              // criando o xml
              $criandoxml = model_relacao_nota_fiscal_em_massa_rede::novacreateNfXml($clientes);
              
              // mandando para a prefeitra e pegando o retorno
              $retorno  = model_relacao_nota_fiscal_em_massa_rede::novacreateNf($criandoxml);
              
              if($retorno->mensagem->codigo =='00001 - Sucesso'){// se deu certo faça
                // continuar banco insert
    
                $numero_nota = $retorno->numero_nfse;
                $link = $retorno->link_nfse;
                $codVerificador = $retorno->cod_verificador_autenticidade;
              
                $dados_cadastro = [
                  'contrato'=>$clientes['vendaId'],
                  'numero_nota'=>$numero_nota,
                  'link'=>$link,
                  'codVerificador'=>$codVerificador
                ];
                
                
                $retornoSaveCelesc = model_relacao_nota_fiscal_em_massa_rede::InsertNotasEmitidasCelesc($dados_cadastro);
                $erros = ['sucesso'=>'REDEASSIST CELESC - As Notas Foram Geradas Com Sucsso!'];
              
    
              
              
              }
            }  
          }  
    
  
      }elseif($operacao == 2){// operação cpfl
        
        if($quantidade>=1){
          // baixando a relação  de clientes para emitir nota
          $relacaoClientesEmitirNotas = model_relacao_nota_fiscal_em_massa_rede::pegarRelacaoNotasMassaRedeAssistCpfl($quantidade,$tempo_descanso);
          

          if($relacaoClientesEmitirNotas->vendaId === 0){
            $dados = "sem dados";
          }else{
            $dados = "com dados";  
          }
          
   
            if($dados == "sem dados"){   // se não tiver dados
              $erros = ['mensagem'=>'Não Existe Clientes Nessa Condição de Tempo!'];  
    
            }else{// s tiver dados
              // pocesso de emissão de notas

              
              
              foreach($relacaoClientesEmitirNotas as $clientes){
                // somente clientes validos
                if($clientes['vendaId']){
                  
                  // criando o xml
                  $criandoxml = model_relacao_nota_fiscal_em_massa_rede::novacreateNfXml($clientes);
                  
                  // mandando para a prefeitra e pegando o retorno
                  $retorno  = model_relacao_nota_fiscal_em_massa_rede::novacreateNf($criandoxml);
    
                  if($retorno->mensagem->codigo =='00001 - Sucesso'){// se deu certo faça
                    // continuar banco insert
    
                    $numero_nota = $retorno->numero_nfse;
                    $link = $retorno->link_nfse;
                    $codVerificador = $retorno->cod_verificador_autenticidade;
                  
                    $dados_cadastro = [
                      'contrato'=>$clientes['vendaId'],
                      'numero_nota'=>$numero_nota,
                      'link'=>$link,
                     'codVerificador'=>$codVerificador
                    ];
                  
                 $retornoSave = model_relacao_nota_fiscal_em_massa_rede::InsertNotasEmitidasCpfl($dados_cadastro);
    
                  $erros = ['sucesso'=>'REDEASSIST CPFL - As Notas Foram Geradas Com Sucsso!'];
                  
    
                  
                  
                  }
                }

                
                
                
              
           
                
              }
            } 
      
          
          
  
        }else{
          $erros = ['mensagem'=>'A Quantidade de notas precisa ser preenchida Corretamente!'];
        }
       
         
      }  
      // EMPRESA -------------------------------------------------TUDOCARD ---------------------------------------------
    }elseif($_POST['empresa'] == 3){
      if($operacao == 1){// operação celesc
        if($quantidade>=1){
          // baixando a relação  de clientes para emitir nota

          
          $relacaoClientesEmitirNotasCelescTudoCard = model_relacao_nota_fiscal_em_massa_tudocard::pegarRelacaoNotasMassaTudoCardCelesc($quantidade,$tempo_descanso);
          //print_r($relacaoClientesEmitirNotasCelescTudoCard );

          if($relacaoClientesEmitirNotasCelescTudoCard->vendaId === 0){
            $dados = "sem dados";
          }else{
            $dados = "com dados";  
          }
          
          if($dados == "sem dados"){   // se não tiver dados
            $erros = ['mensagem'=>'Não Existe Clientes Nessa Condição de Tempo!'];  
    
          }else{ // s tiver dados
            
            foreach($relacaoClientesEmitirNotasCelescTudoCard as $clientes){

              
              // criando o xml
              $criandoxml = model_relacao_nota_fiscal_em_massa_tudocard::novacreateNfXml($clientes);
              
              // mandando para a prefeitra e pegando o retorno
              $retorno  = model_relacao_nota_fiscal_em_massa_tudocard::novacreateNf($criandoxml);
              

              if($retorno->mensagem->codigo =='00001 - Sucesso'){// se deu certo faça
                // continuar banco insert
    
                $numero_nota = $retorno->numero_nfse;
                $link = $retorno->link_nfse;
                $codVerificador = $retorno->cod_verificador_autenticidade;
              
                $dados_cadastro = [
                  'contrato'=>$clientes['vendaId'],
                  'numero_nota'=>$numero_nota,
                  'link'=>$link,
                  'codVerificador'=>$codVerificador
                ];
                
                
                $retornoSaveCelesc = model_relacao_nota_fiscal_em_massa_tudocard::InsertNotasEmitidasTudocardCelesc($dados_cadastro);
                print_r($retornoSaveCelesc);
                echo(", \n");
                $erros = ['sucesso'=>'TUDOCARD CELESC - As Notas Foram Geradas Com Sucsso!'];
              
    
              
              
           
              }  
            }
          
          
          }  



        }else{
          $erros = ['mensagem'=>'A Quantidade de notas precisa ser preenchida Corretamente!'];
        }
      
      }else{
        $erros = ['mensagem'=>'A TUDOCARD Não Possui Essa Operação!'];  
      }  


      // EMPRESA -------------------------------------------------SANTA ASISST ---------------------------------------------
    }  elseif($_POST['empresa'] == 2){

      
      if($operacao == 1){// operação celesc
        if($quantidade>=1){
          // baixando a relação  de clientes para emitir nota
          
          
          $relacaoClientesEmitirNotasCelescSantaAssist = model_relacao_nota_fiscal_em_massa_santaassist::pegarRelacaoNotasMassaSantaAssistCelesc($quantidade,$tempo_descanso);
          
     /*    $relacaoClientesEmitirNotasCelescSantaAssist = [
          'vendaId'=> '574617',
          'valor'=> '39,90',
          'dataCadastro'=> '2023-05-23',
          'dataVenda'=> '2023-05-23',
          'nome'=> 'CLAUDICEIA DAMACENA',
          'tipo'=> 'F',
          'cpfCnpj'=> '97318833987',
          'email'=> 'seminformacao@gmail.com',
          'fone'=> '48996603856',
          'logradouro'=> 'rua do centro',
          'numero'=> '0',
          'cep'=> '88110401',
          'complemento'=> '0',
          'bairro'=> 'WOSOCRIS',
          'cidade'=> 'CRICIUMA',
          'estado'=> 'SC',
          'tom'=> '8233'


         ]; */
        
                 
          if($relacaoClientesEmitirNotasCelescSantaAssist->vendaId === 0){
            $dados = "sem dados";
          }else{
            $dados = "com dados";  
          }
          
          if($dados == "sem dados"){   // se não tiver dados
            $erros = ['mensagem'=>'Não Existe Clientes Nessa Condição de Tempo!'];  
    
          }else{ // s tiver dados

            foreach($relacaoClientesEmitirNotasCelescSantaAssist as $clientes){
                           
              // criando o xml
                $criandoxml = model_relacao_nota_fiscal_em_massa_santaassist::novacreateNfXml($clientes);
                
              //  // mandando para a prefeitra e pegando o retorno
                $retorno  = model_relacao_nota_fiscal_em_massa_santaassist::novacreateNf($criandoxml);
                
              

                if($retorno->mensagem->codigo =='00001 - Sucesso'){// se deu certo faça
                  // continuar banco insert
                  
                  $numero_nota = $retorno->numero_nfse;
                  $link = $retorno->link_nfse;
                  $codVerificador = $retorno->cod_verificador_autenticidade;
                
                  $dados_cadastro = [
                    'contrato'=>$clientes['vendaId'],
                    'numero_nota'=>$numero_nota,
                    'link'=>$link,
                    'codVerificador'=>$codVerificador
                  ];

                  //print_r($dados_cadastro);

                  $retornoSaveCelesc = model_relacao_nota_fiscal_em_massa_santaassist::InsertNotasEmitidasSantaAssistCelesc($dados_cadastro);
                  
                 // print_r($retornoSaveCelesc);
                  
                  $erros = ['sucesso'=>'SANTA ASSIST CELESC - As Notas Foram Geradas Com Sucesso!'];
                
                }    
            }  
          }  


        }else{
          $erros = ['mensagem'=>'A Quantidade de notas precisa ser preenchida Corretamente!'];
        }  
      }else{
        $erros = ['mensagem'=>'A SANTAASSIST Não Possui Essa Operação!'];  
      }  
    
    }  
    


    
    
  }





  if($_SESSION['user']->cargo ==4 ){
    //loadTemplateView('nf_notas_em_massa_rede',['retorno'=>$retorno,'erros'=>$erros]);
    loadTemplateView('nf_notas_em_massa_rede',['erros'=>$erros]);
}else{
    loadTemplateView('tela_inicial');
}


   
  

?>