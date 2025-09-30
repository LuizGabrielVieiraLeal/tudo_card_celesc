<head>
<?php

$atendimento = 0;
$contOperacoes = 0;

?>
<link rel="stylesheet" href="assets/css/menu.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.11/jquery.mask.min.js"></script>

</head>

<main lang="pt-BR" class="content">
    <div class="content-title mb-4">
            <i class="icon icofont-users-social mr-2" style= "color: #5bb398;"></i>
            <div>
                <h1>Criar Acessos Usuarios</h1>
                <h2>Sistema de Criação e Edição dos Usuario do CRM</h2>
            </div>
    </div>
    <div class="card">
        <div class = "card-header">
            <h3><?php
            if($_GET['update']){
                echo("Dados do Usuário:");
            }else{
                echo("Cadastro de Usuario:");
            }
            
            ?></h3>
            
        </div>
        
        <form action="#" method="post" id="post_cadastrar_vendedores">
            <div class ="div_pesquisa ">
                <div class = "dados_pesquisa content-title">
                    <tr class ="tr_forma">
                        <td>
                            <label class = "form-label"for="name_user">Nome Usuário  :</label>
                            <input class = " input-name mr-2" value = "<?=$users->name ?? '' ?>" maxlength="50" placeholder = "                  Informe o nome Completo" type=text id = "name_user" name="name_user"  >
                            
                        </td>
                        <td>
                        
                            <label class = "form-label"for="login_user">Login  :</label>
                            <input class = " input-name mr-2" maxlength="25" value = "<?=$users->login_user ?? '' ?>" placeholder = "                        Informe o login" type=text id = "login_user" name="login_user"  >
                            
                        </td>
                        
                    </tr>
                    <input type="hidden" id="consulta"name = "consulta" >
                </div>
                <div class = "dados_pesquisa <?php
                if($_GET['update']){
                    echo("content-title");
                }
                
                ?>">
                    <tr class ="tr_forma">
                        <td>
                            <?php 
                                if($_GET['update']){
                                    echo("<label class = \"form-label\"for=\"cargo_atual\">Cargo Atual  :</label>");
                                    echo("<input class = \" input-name mr-2\" value = \"{$dadosNomes['nome_cargo']}  \" maxlength=\"50\" placeholder = \"                  Informe o nome Completo\" type=text id = \"cargo_atual\" name=\"cargo_atual\"  >");
                                }
                            
                            ?>
                            
                        </td>
                        <td>
                            <?php 
                                if($_GET['update']){
                                    echo("<label class = \"form-label\"for=\"operacao_atual\">Operação Atual  :</label>");
                                    echo("<input class = \" input-name mr-2\" maxlength=\"40\" value = \"{$dadosNomes['nome_operacao']}\" placeholder = \"                        Informe o login\" type=text id = \"operacao_atual\" name=\"operacao_atual\"  >");
                                    
                                }    
                            
                            ?>
                            
                        </td>
                        
                        
                        
                    </tr>
                    
                </div>
                <div class = "mensagens_erros">
                    <?php include(TEMPLATE_PATH . '/mensagens_erros.php' ) ?>
                </div>
               <?php
                if($_GET['update']){
                    echo("<div class = \"card-header\">
                    <h4>Alterar Dados do Usuário</h4>
            
                </div>");
                }    
               
               ?>
                
                <div class = "dados_pesquisa content-title">
                    <tr class ="tr_forma">
                        <td>
                            <label class = "form-label "for="cadastrar_cargo">Cargo  :</label>
                            <select name="cadastrar_cargo">
                            <?php
                                while((count($cargos)-1)>$atendimento){
                                    echo "<option value=\"" . $cargos[$atendimento]['id'] . "\">" .  $cargos[$atendimento]['cargo'] . "</option>";
                                    $atendimento++;
                                }
                            ?>
                                
                            </select>   
                        </td>
                        <td>
                            <label class = "form-label ml-2"for="cadastrar_Operacao">Operação  :</label>
                            <select name="cadastrar_Operacao">
                            <?php
                                while((count($operacoes)-1)>$contOperacoes){
                                    if($operacoes[$contOperacoes]['empresa']== 3){
                                        echo "<option value=\"" . $operacoes[$contOperacoes]['id'] . "\">" .  $operacoes[$contOperacoes]['operacao'] . "</option>";
                                    }
                                   
                                    $contOperacoes++;
                                }
                            ?>
                                
                            </select>   
                        </td>
                        <td>
                        <?php
                                if($_GET['update']){
                                }else{
                                    echo("<label class = \"form-label ml-2\"for=\"start_date\">Data de Admissão  :</label>");
                                    echo("<input class = \" input mr-2\"  type=date   id = \"start_date\" name=\"start_date\"  >");
                                }    
                            ?>
                            
                            
                            
                        </td>
                        <td>
                            <label class = "form-label ml-2"for="end_date">Data de Demissão  :</label>
                            <input class = " input mr-2"  type=date id = "end_date" name="end_date"  >
                            
                        </td>
                        
                    </tr>
                </div>
                <div class = "dados_pesquisa content-title">
                    <tr class ="tr_forma">
                        <td>
                            <label class = "form-label "for="cadastrar_senha">Senha :</label>
                            <input class = " input-nome mr-2" maxlength="15" type=password id = "cadastrar_senha" name="cadastrar_senha"  >   
                        </td>
                        <td>
                            <label class = "form-label ml-2"for="reconfirmar_senha">Repetir Senha  :</label>
                            <input class = " input mr-2" maxlength="15" type=password id = "reconfirmar_senha" name="reconfirmar_senha"  >  
                        </td>
                        
                        
                    </tr>
                </div>
                
            </div>
            
            
                                
            
                
        </form>

    </div>


    <div class = "card-footer d-flex justify-content-center">
            
        <button class ="btn btn-success btn-lg  mr-2" id="botao_cadastrar" name="botao_cadastrar_vendedor" type="submit" form="post_cadastrar_vendedores" value="Submit">Cadastrar</button>
        <script >
            document.getElementById("botao_cadastrar").onclick = function() {myFunction3()};

            function myFunction3() {
                document.getElementById('consulta').value = 'cadastrar_user';
                
            }
        </script>
        <a href="/controller_gestao_users.php" class="btn btn-secondary btn-lg">Cancelar</a>    
    
    </div>
</main>

