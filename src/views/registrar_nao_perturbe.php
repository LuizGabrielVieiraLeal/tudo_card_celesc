<head>

<link rel="stylesheet" href="assets/css/menu.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.11/jquery.mask.min.js"></script>
</head>


<main lang="pt-BR" class="content">
    <div class="content-title mb-4">
        <i class="icon icofont-angry mr-2" style= "color: #5bb398;"></i>
        <div>
            <h1>Registrar Não Perturbe</h1>
            <h2>Sistema de Registro do não Perturbe</h2>
        </div>
    </div>
    <div class="card">
        <div class = "card-header">
            <h3>Registro Bloqueio de Clientes:</h3>
            
        </div>
        
        <form action="#" method="post" id = "post_registrar_nao_perturbe">
            <div class ="div_pesquisa ">
                <div class = "dados_pesquisa content-title">
                    <tr class ="tr_forma">
                        <td>
                            <label class = "form-label"for="cpf">CPF  :</label>
                            <input class = " input mr-2" placeholder = "     Apenas Numeros" type=text id = "cpf" name="cpf" " >
                            <script type="text/javascript">
                                $("#cpf").mask("00000000000");
                            </script>
                        </td>
                        
                        <td class ="td_form">
                            <label class = "form-label"for="nome_cliente">Nome Cliente  :</label>
                            
                            <input class = " input-name mr-2"placeholder = "               Nome Completo do Cliente" maxlength="40" type=text id = "nome_cliente" name="nome_cliente"  >
                            
                        </td>
                        
                        
                        
                    </tr>
                </div>
                
                
            </div>
            
            <div class ="div_pesquisa ">
                
                <div class = "dados_pesquisa content-title">
                    <tr class ="tr_forma">  
                        
                        <td class ="td_form">
                            <label class = "form-label"for="telefone_contato">Telefone Contato  :</label>
                            
                            <input class = " input mr-2" placeholder = "    (00) 00000-0000" type=text id = "telefone_contato" name="telefone_contato">
                            <script type="text/javascript">
                                $("#telefone_contato").mask("(00) 00000-0000");
                            </script>
                        </td> 
                        
                        <td class ="td_form">
                            <label class = "form-label"for="nome_contato">Nome Responsavel pelo Contato  :</label>
                            
                            <input class = " input-name mr-2"placeholder = "           Nome Completo de quem Ligou" maxlength="40" type=text id = "nome_contato" name="nome_contato">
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
            <input type="hidden" id="registro_nao_perturbe"name = "registro_nao_perturbe" > 
        
             
            
        </form>

    </div>
    <div class = "card-footer d-flex justify-content-center">
    
        <button class ="btn btn-danger btn-lg icofont-angry  ml-3 " id = "botao_registrar_nao_perturbe" name = "botao_registrar_nao_perturbe" type="submit" form="post_registrar_nao_perturbe" value="Submit">Cancelar</button>
        
                                
            <script >
                document.getElementById("botao_registrar_nao_perturbe").onclick = function() {myFunction()};

                function myFunction() {
                    document.getElementById('registro_nao_perturbe').value = 'registro';
                    
                }
        </script>
    </div>

</main>