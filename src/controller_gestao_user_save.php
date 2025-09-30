<?php 

$contaCargos = 0;

session_start();
requireValidSession();// validando sessao

$operacoes = ModelOperacao::listar();
$cargos = model_gestao_usuarios::pegarDadosCargos();
$usuario = null;

if($_GET['update']){// se for para atualizar o usuario
    $usuario = ModelUser::findById($_GET['update']);

    if($_POST) {
        $dados_atualizados = [
            'name' => $_POST['name_user'],
            'login_user' => $_POST['login_user'],
            'cargo' => $_POST['cadastrar_cargo'],
            'operacao' => $_POST['cadastrar_Operacao']
        ];
        if(isset($_POST['end_date']) && !empty($_POST['end_date']))
            $dados_atualizados['end_date'] = $_POST['end_date'];

        if(isset($_POST['cadastrar_senha']) && !empty($_POST['cadastrar_senha'])) {
            $senha = $_POST['cadastrar_senha'];
            $confirma_senha = $_POST['reconfirmar_senha'];

            if($senha != $confirma_senha) {
                $erros = ['mensagem'=>'Senha não modificada. A senha e a confirmação de senha precisam ser iguais'];
            } else {
                $dados_atualizados['password'] = password_hash($senha, PASSWORD_DEFAULT);
            }
            
        }

        $retorno = ModelUser::update($usuario['id'], $dados_atualizados);
        if($retorno) {
            $erros = ['sucesso'=>'Usuário atualizado com sucesso!'];
            header('Location: /controller_gestao_users.php');
        } else {
            $erros = ['messagem'=>'Não foi possível atualizar o usuario com os dados inseridos!'];
            header('Location: /controller_gestao_users.php');
        }
    }
}

// cadastrar user
if(!$_GET['update']){
    if($_POST['consulta']=='cadastrar_user'){
        IF($_POST['name_user'] >10){
            $nome_user = $_POST['name_user'];
            IF($_POST['login_user'] >10 && str_contains($_POST['login_user'],".")){
                $login_user = $_POST['login_user'];
                $cargo_user = $_POST['cadastrar_cargo'];
                $operacao_user = $_POST['cadastrar_Operacao'];
                IF($_POST['start_date']  ){
                    $start_date_user = $_POST['start_date'];
                    if($_POST['cadastrar_senha']==$_POST['reconfirmar_senha']  ){
                        if(strlen($_POST['cadastrar_senha'])>=6){
                            $senhaCadastrar = password_hash(trim($_POST['cadastrar_senha']), PASSWORD_DEFAULT);
                            $dados_cadastro = [
                                'name'=>model_gestao_usuarios::seguranca($nome_user),
                                'login_user'=>model_gestao_usuarios::seguranca(trim($login_user)),
                                'cargo'=>model_gestao_usuarios::seguranca($cargo_user),
                                'operacao'=>model_gestao_usuarios::seguranca($operacao_user),
                                'start_date'=>model_gestao_usuarios::seguranca($start_date_user),
                                'password'=>model_gestao_usuarios::seguranca($senhaCadastrar),
                                'email'=>strtolower($nome_user) . "@email.com"
                            ];

                            $valido = ModelUser::validate($dados_cadastro);
                            if($valido) {
                                $retorno = ModelUser::create($dados_cadastro);
                                $erros = ['sucesso'=>'Usuário criado com sucesso!'];
                                header('Location: /controller_gestao_users.php');
                                exit;
                            } else {
                                $erros = ['messagem'=>'Não foi possível criar o usuario com os dados inseridos!'];
                                header('Location: /controller_gestao_users.php');
                                exit;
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
   
}
// para cadastrar usuario







if($_SESSION['user']->cargo ==4 || $_SESSION['user']->cargo ==2 || $_SESSION['user']->cargo == 6){
    loadTemplateView('save_user',['erros'=>$erros,'cargos'=>$cargos,'operacoes'=>$operacoes,'users'=>$users,'dadosNomes'=>$dadosNomes,
'erros'=>$erros, 'usuario'=>$usuario]);
}else{
    loadTemplateView('tela_inicial');
}    
