<head>
<?php

$atendimento = 0;


?>

<link rel="stylesheet" href="assets/css/menu.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.11/jquery.mask.min.js"></script>

</head>


<main lang="pt-BR" class="content">
    <div class="content-title mb-4">
        <i class="icon icofont-edit-alt mr-2" style= "color: #5bb398;"></i>
        <div>
            <h1>Editar Cliente</h1>
            <h2>Sistema de Edição de dados do cliente</h2>
        </div>
    </div>
    <div class="card">
        <div class = "card-header">
            <h3>Dados do Cliente</h3>
            
        </div>
        
        <form action="#" method="post" id="post_registrar_sac">
            
            
            <div class ="div_pesquisa ">
                <div class = "dados_pesquisa ">
                    <tr class ="tr_forma">  
                        <td class ="td_form">
                            <label class = "form-label"for="nome_cliente">Nome Cliente  :</label>
                            
                            <input class = " input-name mr-2" type=text id = "nome_cliente" name="nome_cliente" value = "<?=$dadosClienteParaEdicao['nome_cliente'] ?? '' ?>" >
                        </td>
                        <td class ="td_form">
                            <label class = "form-label"for="data_nascimento">Data Nascimento  :</label>
                            
                            <input class = " input mr-2" type=text id = "data_nascimento" name="data_nascimento" value = "<?=$dadosClienteParaEdicao['data_nascimento'] ?? '' ?>">
                            <script type="text/javascript">
                                $("#data_nascimento").mask("0000-00-00");
                            </script>
                        </td>
                        <td>
                            <label class = "form-label"for="cpf">CPF  :</label>
                            <input class = " input mr-2" placeholder = "     Apenas Numeros" type=text id = "cpf" name="cpf" value = "<?=$dadosClienteParaEdicao['cpf'] ?? '' ?>" >
                            <script type="text/javascript">
                                $("#cpf").mask("00000000000");
                            </script>
                        </td>
                    </tr>    
                </div>
                <div class = "card-header">
                    
            
                </div>
                <div class ="div_pesquisa ">
                    <div class = "dados_pesquisa ">
                        <tr class ="tr_forma">
                            
                            <td>
                                <label class = "form-label" for="unidade_consumidora">Unidade Consumidora  :</label>
                                <input class = " input mr-2" type=text placeholder = "     Apenas Numeros" id = "unidade_consumidora" name="unidade_consumidora" value = "<?=$dadosClienteParaEdicao['unidade_consumidora'] ?? '' ?>">
                                <script type="text/javascript">
                                    $("#unidade_consumidora").mask("0000000000");
                                </script>
                            </td>
                            <td>
                                <label class = "form-label" for="cidade">Cidade  :</label>
                                <input class = " input-name mr-2" type=text  id = "cidade" name="cidade" value = "<?=$dadosClienteParaEdicao['cidade'] ?? '' ?>">
                                
                            </td>
                            <td>
                                <label class = "form-label" for="cep">Cep  :</label>
                                <input class = " input mr-2" type=text placeholder = "     Apenas Numeros" id = "cep" name="cep" value = "<?=$dadosClienteParaEdicao['cep'] ?? '' ?>">
                                <script type="text/javascript">
                                    $("#cep").mask("00000000");
                                </script>
                            </td>
                                                
                        </tr>
                    </div>
                
                </div>


                <div class = "card-header">
                    <h5>Justificativa da Edição dos Dados:</h5>
            
                </div>
                
                <div class = "dados_pesquisa content-title">
                      
                </div>
                <div class = "mensagens_erros">
                    <?php include(TEMPLATE_PATH . '/mensagens_erros.php' ) ?>
                </div>
                
                <div class = "dados_pesquisa content-title">
                        <label class = "form-label"for="observacoes_gerais">Detalhes da Tratativa :</label>
                            
                        <td class ="td_form">
                            <textarea name="observacoes_gerais" id="observacoes_gerais" cols="130" rows="10"></textarea>
                        </td>   
                        
                    </tr>    
                </div>
                

                    
                    
                
            </div>
        
        
            <input type="hidden" id="editar_dados"name = "editar_dados" >     
            
        </form>

    </div>
    <div class = "card-footer d-flex justify-content-center">
        <button class ="btn btn-warning btn-lg  ml-5"name = "botao_registrar_sac" id = "botao_registrar_sac" type="submit" form="post_registrar_sac" value="Submit">Confirmar Edição de Dados</button>
        <script >
                                document.getElementById("botao_registrar_sac").onclick = function() {myFunction2()};

                                function myFunction2() {
                                    document.getElementById('editar_dados').value = 'editar';
                                    
                                }
                            </script>                      
                                
    </div>

</main>