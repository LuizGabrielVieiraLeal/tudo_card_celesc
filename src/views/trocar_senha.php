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
        <i class="icon icofont-micro-chip mr-2" style= "color: #5bb398;"></i>
        <div>
            <h1>Trocar Senha</h1>
            <h2>Sistema para Troca de senhas</h2>
        </div>
    </div>
    <div class="card">
        <div class = "card-header">
            <h3>Preencha os Campos Necessários:</h3>
            
        </div>
        
        <form action="#" method="post" id="post_cancelar_cliente">
            <div class ="div_pesquisa ">
                <div class = "dados_pesquisa ">
                    <tr class ="tr_forma">
                        <td>
                            <label class = "form-label"for="nova_senha">Nova Senha  :</label>
                            <input class = " input mr-2"  type=password id = "nova_senha" name="nova_senha" " >
                            
                        </td>
                        <td>
                            <label class = "form-label"for="confirme_senha">Confirme a Senha  :</label>
                            <input class = " input mr-2"      type=password id = "confirme_senha" name="confirme_senha" ">
                            
                        </td>
                        
                        <td>
                            <button class = "btn btn-success btn-lg icofont-spinner-alt-5 ml-5 " 
                             type="submit" form="post_cancelar_cliente" value="Submit" id="botao_consulta" name = "botao_consulta"> Trocar a Senha</button>
                             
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
            <div class = "mensagens_erros">
                <?php include(TEMPLATE_PATH . '/mensagens_erros.php' ) ?>
            </div>
            
        
        
             
            
        </form>

    </div>
    

</main>