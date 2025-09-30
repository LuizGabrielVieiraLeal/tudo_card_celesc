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
        <i class="icon icofont-notepad mr-2" style= "color: #5bb398;"></i>
        <div>
            <h1>Emissão de Notas - Massa</h1>
            <h2>Sistema de Emissão de Notas em Massa</h2>
        </div>
        
    </div>
    <div class="card">
        <div class = "card-header">
            <h3>Preencha os dados Necessários:</h3>
            
        </div>
        
        <form action="#" method="post" id="post_emissao_notas_em_massa_rede">
            <div class ="div_pesquisa ">
                
                <div class = "dados_pesquisa content-title">
                <tr class ="tr_forma">
                    <td>
                        <label class = "form-label"for="empresa">Empresa :</label>
                            <select class="mr-2" name="empresa" id="empresa">
                                <option value="1"> REDEASSIST</option>
                                <option value="2"> SANTAASSIST </option>
                                <option value="3"> TUDOCARD </option>
                            </select>
                    </td>    
                </tr>
                </div>
                <div class = "dados_pesquisa ">
                    <tr class ="tr_forma">
                        <td>
                            <label class = "form-label"for="quantidade">Quantidade de Notas  :</label>
                            <input class = " input mr-2" placeholder = "     Apenas Numeros" type=text id = "quantidade" name="quantidade" " >
                            <script type="text/javascript">
                                $("#quantidade").mask("000");
                            </script>
                        </td>
                        <td>
                            <label class = "form-label"for="operacao">Operações  :</label>
                            <select class="mr-2" name="operacao" id="operacao">
                                <option value="1"> Celesc</option>
                                <option value="2"> CPFL</option>
                            </select>    
                        </td>
                        <td>
                            <label class = "form-label"for="tempo_descanso">Tempo de Descanso :</label>
                            <select class="mr-2" name="tempo_descanso" id="tempo_descanso">
                                <option value="1"> Nunca Gerado</option>
                                <option value="2"> 30 dias </option>
                                <option value="3"> 60 dias </option>
                                <option value="4"> 90 dias </option>
                            </select>    
                        </td>
                        
                        <td>
                            <button class = "btn btn-success btn-lg icofont-spinner-alt-5 ml-5 " 
                             type="submit" form="post_emissao_notas_em_massa_rede" value="Submit" id="botao_consulta" name = "botao_consulta"> Gerar Notas</button>
                             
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
                <h5>Resultados</h5>
            
            </div>
            <div class ="div_pesquisa ">
                
                
                <div class = "mensagens_erros">
                    <?php include(TEMPLATE_PATH . '/mensagens_erros.php' ) ?>
                </div>
                <div class = "dados_pesquisa content-title">
                        <label class = "form-label"for="observacoes_gerais">Retorno Prefeitura :</label>
                            
                        <td class ="td_form">
                            <textarea name="observacoes_gerais" id="observacoes_gerais" cols="130" rows="10">
                            <?php // print_r($retorno)

                               
                                
                                
                                for ($i = 1; $i <= $_POST['quantidade']; $i++) {
                              //      print_r($retorno);
                                     if($retorno->mensagem->codigo){
                                        echo("STATUS NOTA : " . $retorno->mensagem->codigo . "\n");
                                        echo("Numero da Nota :" . $retorno->numero_nfse . "\n");
                                        echo("Data Emissão :" . $retorno->data_nfse . "\n");
                                        echo("Hora Emissão :" . $retorno->hora_nfse . "\n");
                                        echo("Link :" . $retorno->link_nfse . "\n \n");
                                     }                                   
                                    
                                    
                                }
                                
                                ?>
                            </textarea>
                        </td>   
                        
                    </tr>    
                </div> 
                
            </div>
        
        
             
            
        </form>

    

</main>