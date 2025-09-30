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
        <i class="icon icofont-offside mr-2" style= "color: #5bb398;"></i>
        <div>
            <h1>Cancelamento Definitivo</h1>
            <h2>Sistema para Cacelar definitivamente </h2>
        </div>
    </div>
    <div class="card">
        <div class = "card-header">
            <h3>Preencha uma das formas de consulta:</h3>
            
        </div>
        
        <form action="#" method="post" id="post_registrar_sac">
            <div class ="div_pesquisa ">
                <div class = "dados_pesquisa ">
                    <tr class ="tr_forma">
                        <td>
                            <label class = "form-label"for="cpf">CPF  :</label>
                            <input class = " input mr-2" placeholder = "     Apenas Numeros" type=text id = "cpf" name="cpf" value = "<?=$consultaCliente['cpf'] ?? '' ?>" >
                            <script type="text/javascript">
                                $("#cpf").mask("00000000000");
                            </script>
                        </td>
                        <td>
                            <label class = "form-label" for="unidade_consumidora">Unidade Consumidora  :</label>
                            <input class = " input mr-2" type=text placeholder = "     Apenas Numeros" id = "unidade_consumidora" name="unidade_consumidora" value = "<?=$consultaCliente['unidade_consumidora'] ?? '' ?>">
                            <script type="text/javascript">
                                $("#unidade_consumidora").mask("0000000000");
                            </script>
                        </td>
                        
                        
                             
                             
                        
                        
                    </tr>
                </div>
                
            </div>
            <div class = "card-header">
                <h5>Dados e Registros do Cliente:</h5>
            
            </div>
            <div class ="div_pesquisa ">
                <div class = "dados_pesquisa ">
                    <tr class ="tr_forma">  
                        <td class ="td_form">
                            <label class = "form-label"for="nome_cliente">Nome Cliente  :</label>
                            
                            <input class = " input-name mr-2" type=text id = "nome_cliente" name="nome_cliente" value = "<?=$consultaCliente['nome_cliente'] ?? '' ?>" >
                        </td>
                        <td class ="td_form">
                            <label class = "form-label"for="situacao">Situação  :</label>
                            
                            <input class = " input mr-2" type=text id = "situacao" name="situacao" value = "<?=$consultaCliente['situacao'] ?? '' ?>">
                        </td>
                        <td class ="td_form">
                            <label class = "form-label"for="data_venda">Venda  :</label>
                            
                            <input class = " input mr-2" type=text id = "data_venda" name="data_venda" value= "<?=$consultaCliente['data_venda'] ?? '' ?>">
                        </td> 
                    </tr>    
                </div>
                <div class = "card-header">
                    
            
                </div>
               
                <div class = "mensagens_erros">
                    <?php include(TEMPLATE_PATH . '/mensagens_erros.php' ) ?>
                </div>
                
                <input type="hidden" id="desfazer_cancelamento"name = "desfazer_cancelamento" >    
            </div>
        
        
             
            
        </form>

    </div>
    <div class = "card-footer d-flex justify-content-center">
        <button class ="btn btn-danger btn-lg icofont-power-zone ml-5"name = "botao_registrar_sac" id = "botao_registrar_sac" type="submit" 
            form="post_registrar_sac" value="Submit">Cancelar Definitivamente</button>
        <script >
                                document.getElementById("botao_registrar_sac").onclick = function() {myFunction2()};

                                function myFunction2() {
                                    document.getElementById('desfazer_cancelamento').value = 'cancelamento_desfeito';
                                    
                                }
                            </script>                      
                                
    </div>

</main>