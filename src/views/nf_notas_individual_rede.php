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
        <i class="icon icofont-user-alt-5 mr-2" style= "color: #5bb398;"></i>
        <div>
            <h1>Emissão de Notas - Individual</h1>
            <h2>Sistema de Emissão de Nota Individual</h2>
        </div>
        <div class = "nome_empresa_tarefas">
          <h5>REDEASSIST </h5>  
        </div>
    </div>
    <div class="card">
        <div class = "card-header">
            <h3>Preencha os dados Necessários:</h3>
            
        </div>
        
        <form action="#" method="post" id="post_cancelar_cliente">
            <div class ="div_pesquisa content-title">
                <div class = "dados_pesquisa ">
                    <tr class ="tr_forma">
                        <td>
                            <label class = "form-label"for="nome_cliente">Nome Cliente  :</label>
                            <input class = " input-name mr-2" placeholder = "                 Nome Completo do Cliente" maxlength="30" type=text id = "nome_cliente" name="nome_cliente" " >
                            
                        </td>
                        <td>
                            <label class = "form-label"for="cpf_cnpj">CPF/CNPJ  :</label>
                            <input class = " input mr-2" placeholder = "     Apenas Numeros" type=text id = "cpf_cnpj" name="cpf_cnpj" " >
                            <script type="text/javascript">
                                $("#cpf_cnpj").mask("00000000000000");
                            </script>
                        </td>
                        <td>
                            <label class = "form-label"for="tipo">Tipo  :</label>
                            <select class="mr-2" name="tipo" id="tipo">
                                <option value="F">F</option>
                                <option value="J">J</option>
                            </select>    
                        </td>

                        <td>
                            <label class = "form-label"for="valor_nota">Valor da Nota  :</label>
                            <input class = " input mr-2" placeholder = "     Apenas Numeros" type="number" min="0.01" step="0.01" id = "valor_nota" name="valor_nota" " >
                            
                        </td>
                        
                        
                    </tr>
                </div>
                
            </div>
            <div class = "card-header">
                <h4>Endereço:</h4>
            </div>
            <div class ="div_pesquisa content-title">
                <div class = "dados_pesquisa ">
                    <tr class ="tr_forma">
                        <td>
                            <label class = "form-label"for="nome_cliente">Logradouro  :</label>
                            <input class = " input-name mr-2" placeholder = "                 Nome Completo do Cliente" maxlength="30" type=text id = "nome_cliente" name="nome_cliente" " >
                            
                        </td>
                        <td>
                            <label class = "form-label"for="cpf_cnpj">N°  :</label>
                            <input class = " input mr-2" placeholder = "     Apenas Numeros" type=text id = "cpf_cnpj" name="cpf_cnpj" " >
                            <script type="text/javascript">
                                $("#cpf_cnpj").mask("0000");
                            </script>
                        </td>
                        <td>
                            <label class = "form-label"for="cpf_cnpj">Complemento  :</label>
                            <input class = " input-name mr-2" placeholder = "     Apenas Numeros" type=text id = "cpf_cnpj" name="cpf_cnpj" " >
                            <script type="text/javascript">
                                $("#cpf_cnpj").mask("0000");
                            </script>
                        </td>
                        
                    </tr>
                </div>
            </div>
            <div class ="div_pesquisa content-title">
                <div class = "dados_pesquisa ">
                    <tr class ="tr_forma">
                        <td>
                            <label class = "form-label"for="nome_cliente">Bairro  :</label>
                            <input class = " input-name mr-2"  maxlength="30" type=text id = "nome_cliente" name="nome_cliente" " >
                            
                        </td>
                        <td>
                            <label class = "form-label"for="cpf_cnpj">Cidade  :</label>
                            <input class = " input-name mr-2"  type=text id = "cpf_cnpj" name="cpf_cnpj" " >
                            <script type="text/javascript">
                                $("#cpf_cnpj").mask("0000");
                            </script>
                        </td>
                        <td>
                            <label class = "form-label"for="cep">Cep  :</label>
                            <input class = " input mr-2" placeholder = "     Apenas Numeros" type=text id = "cep" name="cep" " >
                            <script type="text/javascript">
                                $("#cep").mask("00000000");
                            </script>
                        </td>
                        
                    </tr>
                </div>
            </div>
            <div class = "card-header">
                <h4>Demais Dados:</h4>
            </div>
            <div class ="div_pesquisa content-title">
                <div class = "dados_pesquisa ">
                    <tr class ="tr_forma">
                        <td>
                            <label class = "form-label"for="email">E-mail  :</label>
                            <input class = " input-name mr-2"  maxlength="30" type=email id = "email" name="email" " >
                            
                        </td>
                        <td>
                            <label class = "form-label"for="telefone">Telefone  :</label>
                            <input class = " input mr-2"  type=text id = "telefone" name="telefone" " >
                            <script type="text/javascript">
                                $("#telefone").mask("00000000000");
                            </script>
                        </td>
                        
                        
                    </tr>
                </div>
            </div>
            <div class = "card-header">
                <h5>Resultados</h5>
            
            </div>
            <div class ="div_pesquisa ">
                <div class = "content-title ">
                    <tr class ="tr_forma">  
                        <td class ="td_form">
                            <label class = "form-label"for="nome_cliente">Notas Geradas  :</label>
                            
                            <input class = " input-name mr-2" type=text id = "nome_cliente" name="nome_cliente" value = "<?=$consultaCliente->nome_cliente ?? '' ?>" >
                        </td>
                        <td class ="td_form">
                            <label class = "form-label"for="situacao">Valor Gerado  :</label>
                            
                            <input class = " input mr-2" type=text id = "situacao" name="situacao" value = "<?=$consultaCliente->situacao ?? '' ?>">
                        </td>
                        
                    </tr>    
                </div>
                
                
                <div class = "mensagens_erros">
                    <?php include(TEMPLATE_PATH . '/mensagens_erros.php' ) ?>
                </div>
                <div class = "dados_pesquisa content-title">
                        <label class = "form-label"for="observacoes_gerais">Retorno Prefeitura :</label>
                            
                        <td class ="td_form">
                            <textarea name="observacoes_gerais" id="observacoes_gerais" cols="130" rows="10"></textarea>
                        </td>   
                        
                    </tr>    
                </div> 
                
            </div>
        
        
             
            
        </form>
        <div class = "card-footer d-flex justify-content-center">
        
            <button class ="btn btn-success btn-lg icofont-spinner-alt-5 ml-5" id = "botao_cancelamento" name = "botao_cancelamento" type="submit" form="post_cancelar_cliente" value="Submit">Gerar Nota</button>
            <script>
                document.getElementById("botao_cancelamento").onclick = function() {myFunctionCacelmento()};

                function myFunctionCacelmento() {
                    document.getElementById('consulta').value = 'cancelamento';
                    
                }
            </script>
    </div>

    

</main>