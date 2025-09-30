<?php 

$contaCargos = 0;

session_start();
requireValidSession();// validando sessao

$dados=$_POST;


  
$cargos = model_gestao_usuarios::pegarDadosCargos();

$operacoes = model_gestao_usuarios::pegarDadosOperacoes();



if($_GET['update']){// se for para atualizar o usuario
    $users = User::get();// pegando os usuarios

    foreach($users as $user){
        if($_GET['update'] == $user->id){

           
            $users = $user;// peguei os dados do user atual
            $users->start_date = (new DateTime($user->start_date))->format('d/m/Y');
            
             
             foreach($cargos as $cargo){
                

                if($cargo['id'] == $users->cargo){

                    foreach($operacoes as $operacao){
                        
                        if($operacao['id'] == $users->operacao){

                            $dadosNomes = [
                                'nome_cargo'=>$cargo['cargo'],
                                'nome_operacao'=>$operacao['operacao']
                            ];
                           
                            // controle de click
                            if($_POST['consulta']=='cadastrar_user'){
                                

                                if($_POST['operacao_atual']== 'TODAS'){// definindo as operações
                                    $operacaoFinal = 10;
                                }else{
                                    $operacaoFinal = $_POST['cadastrar_Operacao']; 

                                }

                                if($_POST['cadastrar_senha']==$_POST['reconfirmar_senha']  ){
                                    
                                    if(strlen($_POST['cadastrar_senha'])>=6){
                                        $senhaCadastrar = password_hash($_POST['cadastrar_senha'], PASSWORD_DEFAULT);

                                        // dados update
                                        $dadosUpdate = [

                                            'id'=>$users->id,
                                            'password'=>model_gestao_usuarios::seguranca($senhaCadastrar),
                                            'end_date'=>model_gestao_usuarios::seguranca($_POST['end_date']),
                                            'cargo'=>model_gestao_usuarios::seguranca($_POST['cadastrar_cargo']),
                                            'operacao'=>model_gestao_usuarios::seguranca($operacaoFinal),
                                        ];

                                        $retorno = model_gestao_usuarios::UpdateUsuario($dadosUpdate);
                                        print_r($retorno);
            
                                        if(gettype($retorno)=="integer"){
                                            $erros = ['sucesso'=>'Dados do Usuário Alterados com Sucesso!'];    
                                            
                                        }else{
                                            $erros = ['mensagem'=>$retorno];    
                                        }
                                        
                                        
                                    }else{
                                        $erros = ['mensagem'=>'A Senha Precisa ter no Minimo 6 Caracteres'];    
                                    }

                                }else{
                                    $erros = ['mensagem'=>'A Senha e a Confirmação de Senha Precisam ser Iguais'];
                                }
                            }

                                
                          

                        }
                    }
                }
                

             }
           
            
            // pegar o nome do cargo
        
        }
        
    }
}

// cadastrar user

    if($_POST['consulta']=='cadastrar_user' && !isset($_GET['update'])){
        
        if(strlen($_POST['name_user']) >10){
            $nome_user = $_POST['name_user'];
            if(strlen($_POST['login_user']) >10 ){
                $login_user = $_POST['login_user'];
                $cargo_user = $_POST['cadastrar_cargo'];
                $operacao_user = $_POST['cadastrar_Operacao'];
                if($_POST['start_date']  ){
                    $start_date_user = $_POST['start_date'];
                    if($_POST['cadastrar_senha']==$_POST['reconfirmar_senha']  ){
                        if(strlen($_POST['cadastrar_senha'])>=6){
                            $senhaCadastrar = password_hash($_POST['cadastrar_senha'], PASSWORD_DEFAULT);
                            $dados_cadastro = [
                                'name_user'=>model_gestao_usuarios::seguranca($nome_user),
                                'login_user'=>model_gestao_usuarios::seguranca($login_user),
                                'email'=>strtolower($login_user).'@email.com',
                                'cargo_user'=>model_gestao_usuarios::seguranca($cargo_user),
                                'operacao_user'=>model_gestao_usuarios::seguranca($operacao_user),
                                'start_date'=>model_gestao_usuarios::seguranca($start_date_user),
                                'cadastrar_senha'=>model_gestao_usuarios::seguranca($senhaCadastrar)
                            ];
                            

                            // CADASTRRA USERS

                            $retorno = model_gestao_usuarios::InsertUsuario($dados_cadastro);
            
                            if(gettype($retorno)=="integer"){
                                $erros = ['sucesso'=>'Usuario Cadastrado com Sucesso!'];    
                        
                            }elseif(str_contains($retorno, "unique")){
                                $erros = ['cancelamento_recusado'=>'Usuário Já Consta como Cadastrado!'];
                            
                            }else{
                                $erros = ['mensagem'=>$retorno];    
                            }


                        }else{
                            $erros = ['mensagem'=>'A Senha Precisa ter no Minimo 6 Caracteres'];    
                        }    
                    
                    }else{
                        $erros = ['mensagem'=>'A Senha e a Confirmação de Senha Precisam ser Iguais'];
                    }
                    
                }else{
                    $erros = ['mensagem'=>'Preencha a Data de Admissão!'];
                }   
                
            }else{
                $erros = ['mensagem'=>'Preencha o Login do Usuário com no Minimo 10 Caracteres cotendo .(ponto) !'];
            }
        }else{
            $erros = ['mensagem'=>'Preencha o Nome do Usuário com no Minimo 10 Caracteres!'];
        }

    }    
   

// para cadastrar usuario






if($_SESSION['user']->cargo ==4 or $_SESSION['user']->cargo ==2){
    loadTemplateView('save_user',['erros'=>$erros,'cargos'=>$cargos,'operacoes'=>$operacoes,'users'=>$users,'dadosNomes'=>$dadosNomes,
'erros'=>$erros]);
}else{
    loadTemplateView('tela_inicial');
}    
