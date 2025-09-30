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
        <i class="icon icofont-ban mr-2" style= "color: #5bb398;"></i>
        <div>
            <h1>Cancelar Cliente</h1>
            <h2>Sistema de Cancelamento dos clientes</h2>
        </div>
    </div>
    <div class="card">
        <div class = "card-header">
            <h3>Preencha uma das formas de consulta:</h3>
            
        </div>
        
        <form action="#" method="post" id="post_cancelar_cliente">
        <input type="hidden" id="_id_client"name = "_id_client" > 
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
                            <label class = "form-label"for="unidade_consumidora">Unidade Consumidora  :</label>
                            <input class = " input mr-2" placeholder = "     Apenas Numeros"     type=text id = "unidade_consumidora" name="unidade_consumidora" value ="<?=$consultaCliente['unidade_consumidora'] ?? '' ?>">
                            <script type="text/javascript">
                                $("#unidade_consumidora").mask("0000000000");
                            </script>
                        </td>
                        
                        <td>
                            <button class = "btn btn-success btn-lg icofont-spinner-alt-5 ml-5 " 
                             type="submit" form="post_cancelar_cliente" value="Submit" id="botao_consulta" name = "botao_consulta"> Consultar</button>
                             
                             <input type="hidden" id="consulta"name = "consulta" > 
                             
                             <script>
                                document.getElementById("botao_consulta").onclick = function() {myFunction()};

                                function myFunction() {
                                    //$('#consulta').value('consulta');
                                    document.getElementById('consulta').value = 'consulta';
                                    
                                }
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
                            
                            <input class = " input mr-2" type=text id = "data_venda" name="data_venda" value = "<?=$consultaCliente['data_venda'] ?? '' ?>">
                        </td>
                        <?php if(isset($is_cancelled) && $is_cancelled):?>
                            
                            <td class ="td_form">
                                <img src="assets\image\cancelled.png" width="30" height="30">
                                <label>definitivamente cancelado</label>
                            </td> 
                        <?php endif; ?>
                        
                    </tr>    
                </div>
                <div class = "card-header">
                    <h5>Registro de Cancelamento:</h5>
            
                </div>
                <div class = "dados_pesquisa content-title">
                    <tr class ="tr_forma">  
                        
                        <td class ="td_form">
                            <label class = "form-label"for="motivo_cancelamento">Motivo Cancelamento  :</label>
                            
                            <select class="mr-2" name="motivo_cancelamento" id="motivo_cancelamento">
                            <?php
                                while((count($motivosCancelamentos)-1)>$atendimento){
                                    echo "<option value=\"" . $motivosCancelamentos[$atendimento]['id'] . "\">" .  $motivosCancelamentos[$atendimento]['motivo_cancelamento'] . "</option>";
                                    $atendimento++;
                                }
                            ?>
                               
                            </select>
                        </td>
                         
                        <td class ="td_form">
                            <label class = "form-label"for="telefone_contato">Telefone Contato  :</label>
                            
                            <input class = " input mr-2" placeholder = "    (00)00000-0000)" type=text id = "telefone_contato" name="telefone_contato">
                            <script type="text/javascript">
                                $("#telefone_contato").mask("(00) 00000-0000");
                            </script>
                        </td> 
                        
                    </tr>    
                </div>
                <div class = "dados_pesquisa content-title">
                    <tr class ="tr_forma">  
                        
                        <td class ="td_form">
                            <label class = "form-label"   for="nome_contato">Nome Responsavel pelo Contato  :</label>
                            
                            <input class = " input-name mr-2" maxlength="30" placeholder = "                       Nome e Sobrenome" type=text id = "nome_contato" name="nome_contato">
                        </td> 
                        
                    </tr>    
                </div>
                <div class = "mensagens_erros">
                    <?php include(TEMPLATE_PATH . '/mensagens_erros.php' ) ?>
                </div>
                <div class = "dados_pesquisa content-title">
                        <label class = "form-label"for="observacoes_gerais">Cadastrar Det. do Atendimento :</label>
                            
                        <td class ="td_form">
                            <textarea name="observacoes_gerais" id="observacoes_gerais" cols="130" rows="10"></textarea>
                        </td>   
                        
                    </tr>    
                </div>
                
                

                    
                    
                
            </div>
               
            <div class = "card-footer d-flex justify-content-center">
    <?php if(isset($is_cancelled) && $is_cancelled):?>
    <button class ="btn btn-success btn-lg icofont-ban"
    onclick="confirmarCancelamento()"
    type="submit">Desfazer cancelamento</button>
  
     <script type="text/javascript"> 
          function confirmarCancelamento() {
            var resposta = confirm('Realmente deseja desfazer o cancelamento definitivo?');
            if (resposta) {
                document.getElementById('consulta').value = 'desfazer_cancelamento';  
            } 
        }
        
     </script>
   
         <?php else: ?>
            <button class ="btn btn-danger btn-lg icofont-ban" 
                id="botao_cancelamento" name="botao_cancelamento"
                 type="submit"
                  form="post_cancelar_cliente"
                 value="submit">Cancelar</button>
            <?php endif; ?>
   <script>
            document.getElementById("botao_cancelamento").onclick = function() {myFunctionCacelmento()};

            function myFunctionCacelmento() {
                document.getElementById('consulta').value = 'cancelamento';
                
            }
        </script> 
 
    </div>

        </form>

    </div>
   
</main>