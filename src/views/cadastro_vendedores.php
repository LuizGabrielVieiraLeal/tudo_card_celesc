<head>

<link rel="stylesheet" href="assets/css/menu.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.11/jquery.mask.min.js"></script>

</head>

<main lang="pt-BR" class="content">
    <div class="content-title mb-4">
            <i class="icon icofont-contact-add mr-2" style= "color: #5bb398;"></i>
            <div>
                <h1>Cadastrar Vendedor</h1>
                <h2>Sistema de Cadastro de Vendedores</h2>
            </div>
    </div>
    <div class="card">
        <div class = "card-header">
            <h3>Consulta de Vendedor:</h3>
            
        </div>
        
        <form action="#" method="post" id="post_cadastrar_vendedores">
            <div class ="div_pesquisa ">
                <div class = "dados_pesquisa content-title">
                    <tr class ="tr_forma">
                        <td>
                            <label class = "form-label"for="cpf">CPF  :</label>
                            <input class = " input mr-2" placeholder = "     Apenas Numeros" type=text id = "cpf" name="cpf" value = "<?=$dados_vendedor[0]['cpf'] ?? '' ?>" >
                            <script type="text/javascript">
                                $("#cpf").mask("00000000000");
                            </script>
                        </td>
                        <input type="hidden" id="tipo_pesquisa"name = "tipo_pesquisa" > 
                        
                        <td>
                            <button class = "btn btn-success btn-lg icofont-spinner-alt-5 ml-5 " 
                             type="submit" form="post_cadastrar_vendedores" value="Submit" id="botao_consulta" name = "botao_consulta"> Consultar</button>
                       
                             <script >
                                document.getElementById("botao_consulta").onclick = function() {myFunction()};

                                function myFunction() {
                                    document.getElementById('tipo_pesquisa').value = 'consulta';
                                    
                                }
                            </script>
                        </td>
                        
                        
                    </tr>
                </div>
                <div class = "dados_pesquisa content-title">
                    <tr class ="tr_forma">
                        <td>
                            <label class = "form-label"for="nome_vendedor">Vendedor:</label>
                            <input class = " input-name mr-2"  type=text id = "nome_vendedor" name="nome_vendedor"  value = "<?=$dados_vendedor[0]['nome_vendedor'] ?? '' ?>">
                            
                        </td>
                        <td>
                            <label class = "form-label"for="situacao">Situação:</label>
                            <input class = " input mr-2"  type=text id = "situacao" name="situacao" value = "<?=$dados_vendedor[0]['situacao'] ?? '' ?>" >
                            
                        </td>
                        <td>
                            <label class = "form-label"for="operacao_atual">Operação:</label>
                            <input class = " input mr-2"  type=text id = "operacao_atual" name="operacao_atual" value = "<?=$dados_vendedor[0]['operacao'] ?? '' ?>" >
                            
                        </td>
                        <td>
                            <label class = "form-label"for="equipe">Equipe:</label>
                            <input class = " input mr-2"  type=text id = "equipe" name="equipe" value = "<?=$dados_vendedor[0]['equipe'] ?? '' ?>" >
                            
                        </td>
                        
                       
                        
                        
                    </tr>
                </div>
                
            </div>
            <div class = "card-header">
                <h3>Alterar Situação do Vendedor:</h3>
            
            </div>
            <div class ="div_pesquisa ">
                <div class = "dados_pesquisa content-title">
                    <tr class ="tr_forma">
                        <td>
                            <label class = "form-label"for="alterar_situacao">Situação  :</label>
                            <select class = "options" name="alterar_situacao" >
                                <option value="Ativo">Ativo</option>
                                <option value="Inativo">Inativo</option>
                                
                            </select>   
                        </td>
                        <td>
                            <label class = "form-label "for="alterar_operacao">Operação  :</label>
                            <select class = "options" name="alterar_operacao">
                                <?php
                                    foreach($operacoes as $operacao)
                                        echo '<option value="' . $operacao['Id'] . '">' . $operacao['operacao'] . '</option>';
                                ?>
                            </select>   
                        </td>
                        <td>
                            <label class = "form-label"for="alterar_equipe">Equipe  :</label>
                            <select class = "options" name="alterar_equipe">
                                <?php
                                    foreach($equipes as $equipe)
                                        echo '<option value="' . $equipe['Id'] . '">' . $equipe['supervisor'] . '</option>';
                                ?>
                            </select>   
                        </td>
                        
                        
                        <td>
                            <button class = "btn btn-warning btn-lg icofont-pen ml-5 " type="submit" form="post_cadastrar_vendedores" id = "botao_alterar"name = "botao_alterar" value="Submit"> Alterar</button>
                            <script >
                                document.getElementById("botao_alterar").onclick = function() {myFunction2()};

                                function myFunction2() {
                                    document.getElementById('tipo_pesquisa').value = 'alterar';
                                    
                                }
                            </script>
                        </td>
                        
                        
                    </tr>
                </div>
                
                
            </div>
            <div class = "mensagens_erros">
                <?php include(TEMPLATE_PATH . '/mensagens_erros.php' ) ?>
            </div>
            <div class = "card-header">
                <h3>Cadastrar Vendedor :</h3>
            
            </div>
            <div class ="div_pesquisa ">
                <div class = "dados_pesquisa ">
                    <tr class ="tr_forma">
                        <td>
                            <label class = "form-label"for="cadastrar_cpf">CPF  :</label>
                            <input class = " input mr-2" placeholder = "     Apenas Numeros" type=text id = "cadastrar_cpf" name="cadastrar_cpf"  >
                            <script type="text/javascript">
                                $("#cpf").mask("00000000000");
                            </script>
                        </td>
                        <td>
                            <label class = "form-label"for="cadastrar_nome_vendedor">Nome Colaborador  :</label>
                            <input class = " input-name mr-2" placeholder = "       Nome Igual ao Cadastrado na Ibridge"     type=text id = "cadastrar_nome_vendedor" name="cadastrar_nome_vendedor" >
                            
                        </td>
                        <td>
                            <label class = "form-label"for="cadastrar_operacao">Operação  :</label>
                            <select name="cadastrar_operacao">
                                <?php
                                    foreach($operacoes as $operacao)
                                        echo '<option value="' . $operacao['Id'] . '">' . $operacao['operacao'] . '</option>';
                                ?>
                            </select>   
                        </td>
                        <td>
                            <label class = "form-label"for="cadastrar_equipe">Equipe  :</label>
                            <select name="cadastrar_equipe">
                                <?php
                                    foreach($equipes as $equipe)
                                        echo '<option value="' . $equipe['Id'] . '">' . $equipe['supervisor'] . '</option>';
                                ?>
                            </select>   
                        </td>
                        
                        
                        
                        
                    </tr>
                </div>
                
            </div>     
        </form>

    </div>


    <div class = "card-footer d-flex justify-content-center">
            
        <button class ="btn btn-success btn-lg icofont-contact-add " id="botao_cadastrar_vendedor" name="botao_cadastrar_vendedor" type="submit" form="post_cadastrar_vendedores" value="Submit">Cadastrar</button>
        <script >
            document.getElementById("botao_cadastrar_vendedor").onclick = function() {myFunction3()};

            function myFunction3() {
                document.getElementById('tipo_pesquisa').value = 'cadastrar_vendedor';
                
            }
        </script>    
    
    </div>
</main>

