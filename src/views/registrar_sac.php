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
        <i class="icon icofont-live-messenger mr-2" style= "color: #5bb398;"></i>
        <div>
            <h1>Registrar SAC</h1>
            <h2>Sistema de Atendimento ao cliente</h2>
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
                            <input class = " input mr-2" placeholder = "     Apenas Numeros" type=text id = "cpf" name="cpf" value = "<?=$consultaCliente->cpf ?? '' ?>" >
                            <script type="text/javascript">
                                $("#cpf").mask("00000000000");
                            </script>
                        </td>
                        <td>
                            <label class = "form-label" for="unidade_consumidora">Unidade Consumidora  :</label>
                            <input class = " input mr-2" type=text placeholder = "     Apenas Numeros" id = "unidade_consumidora" name="unidade_consumidora" value = "<?=$consultaCliente->unidade_consumidora ?? '' ?>">
                            <script type="text/javascript">
                                $("#unidade_consumidora").mask("0000000000");
                            </script>
                        </td>
                        <td>
                            <button class = "btn btn-success btn-lg icofont-spinner-alt-5 ml-5 " name = "botao_consulta" id = "botao_consulta" type="submit" form="post_registrar_sac" value="Submit"> Consultar</button>
                        </td>
                        <input type="hidden" id="consulta_registro_sac"name = "consulta_registro_sac" > 
                             
                             <script >
                                document.getElementById("botao_consulta").onclick = function() {myFunction()};

                                function myFunction() {
                                    document.getElementById('consulta_registro_sac').value = 'consulta';
                                    
                                }
                            </script>
                        
                        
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
                            
                            <input class = " input-name mr-2" type=text id = "nome_cliente" name="nome_cliente" value = "<?=$consultaCliente->nome_cliente ?? '' ?>" >
                        </td>
                        <td class ="td_form">
                            <label class = "form-label"for="situacao">Situação  :</label>
                            
                            <input class = " input mr-2" type=text id = "situacao" name="situacao" value = "<?=$consultaCliente->situacao ?? '' ?>">
                        </td>
                        <td class ="td_form">
                            <label class = "form-label"for="data_venda">Venda  :</label>
                            
                            <input class = " input mr-2" type=text id = "data_venda" name="data_venda" value= "<?=$consultaCliente->data_venda ?? '' ?>">
                        </td> 
                    </tr>    
                </div>
                <div class = "card-header">
                    <h5>Registro Atendimento ao Cliente:</h5>
            
                </div>
                <div class = "dados_pesquisa content-title">
                    <tr class ="tr_forma">  
                        
                        <td class ="td_form">
                            <label class = "form-label"for="motivo_atendimento">Motivo do Atendimento  :</label>
                            
                            <select class="mr-2" name="motivo_atendimento" id="motivo_atendimento">
                            <?php
                                while((count($relacaoMotivosAtendimentos)-1)>$atendimento){
                                    echo "<option value=\"" . $relacaoMotivosAtendimentos[$atendimento]['id'] . "\">" .  $relacaoMotivosAtendimentos[$atendimento]['motivo_atendimento'] . "</option>";
                                    $atendimento++;
                                }
                            ?>
                            </select>
                        </td>
                         
                        <td class ="td_form">
                            <label class = "form-label"for="telefone_contato">Telefone Contato  :</label>
                            
                            <input class = " input mr-2" type=text placeholder = "    (00)00000-0000)"id = "telefone_contato" name="telefone_contato">
                            <script type="text/javascript">
                                $("#telefone_contato").mask("(00) 00000-0000");
                            </script>
                        </td> 
                        
                    </tr>    
                </div>
                <div class = "dados_pesquisa content-title">
                    <tr class ="tr_forma">  
                        
                        <td class ="td_form">
                            <label class = "form-label"for="nome_contato">Nome Responsavel pelo Contato  :</label>
                            
                            <input class = " input-name mr-2" placeholder = "                        Nome e Sobrenome" type=text id = "nome_contato" name="nome_contato">
                        </td> 
                        
                        
                        
                    </tr>    
                </div>
                <div class = "mensagens_erros">
                    <?php include(TEMPLATE_PATH . '/mensagens_erros.php' ) ?>
                </div>
                <div class = "dados_pesquisa content-title">
                        <label class = "form-label"for="observacoes_gerais">Detalhes de Contatos :</label>
                            
                        <td class ="td_form">
                            <textarea name="observacoes_gerais" id="observacoes_gerais" cols="130" rows="10"></textarea>
                        </td>   
                        
                    </tr>    
                </div>
                

                    
                    
                
            </div>
        
        
             
            
        </form>

    </div>
    <div class = "card-footer d-flex justify-content-center">
        <button class ="btn btn-warning btn-lg icofont-ban ml-5"name = "botao_registrar_sac" id = "botao_registrar_sac" type="submit" form="post_registrar_sac" value="Submit">Registrar Atendimento</button>
        <script >
                                document.getElementById("botao_registrar_sac").onclick = function() {myFunction2()};

                                function myFunction2() {
                                    document.getElementById('consulta_registro_sac').value = 'registrar_sac';
                                    
                                }
                            </script>                      
                                
    </div>

</main>