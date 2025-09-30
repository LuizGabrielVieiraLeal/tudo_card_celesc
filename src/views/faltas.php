<head>

<link rel="stylesheet" href="assets/css/menu.css">
</head>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.11/jquery.mask.min.js"></script>


<main lang="pt-BR" class="content">
    <div class="content-title mb-4">
        <i class="icon icofont-rolling-eyes mr-2" style= "color: #5bb398;"></i>
        <div>
            <h1>Cadastrar as Faltas dos Colaboradores</h1>
            <h2>Sistema para Cadastro Faltas dos Colaoradores</h2>
        </div>
    </div>
    <div class="card">
        <div class = "card-header">
            <h3>Preencha uma das formas de consulta:</h3>
            
        </div>
        
        <form action="#" method="post" id ="form_consultar_faltas">
            <div class ="div_pesquisa ">
                <div class = "dados_pesquisa content-title">
                    <tr class ="tr_forma">
                        <td>
                        
                            <label class = "form-label"for="cpf">CPF Vendedor  :</label>
                            <input class = " input mr-2" value = "<?=$faltasCadastradas[0]['cpf_vendedor'] ?? ''?>" type=text id = "cpf" name="cpf" placeholder = "       Apenas numeros">
                            <script type="text/javascript">
                                $("#cpf").mask("00000000000");
                            </script>
                        </td>
                        <td>
                        
                            <label class = "form-label"for="nome_vendedor">Nome Vendedor  :</label>
                            <input class = " input-name mr-2" value = "<?=$faltasCadastradas[0]['nome_vendedor'] ?? ''?>"  type=text id = "nome_vendedor" name="nome_vendedor" placeholder = "                     Nome Igual ao Ibridge">
                            
                        </td>
                        <td class ="td_form">
                            <label class = "form-label"for="tempo_consulta">Tempo Consulta  :</label>
                            
                            <select class="mr-5" name="tempo_consulta" id="tempo_consulta">
                                <option value="30">30 dias</option>
                                <option value="60">60 dias</option>
                                <option value="90">90 dias</option>
                                
                            </select>
                        </td>
                        <input type="hidden" id="tipo_consulta"name = "tipo_consulta" > 
                             
                             
                        <td>
                            <button class = "btn btn-success btn-lg icofont-spinner-alt-5 ml-5 " type="submit" id="botao_consulta" name="botao_consulta" form="form_consultar_faltas" value="Submit"> Consultar</button>
                            <script>
                                document.getElementById("botao_consulta").onclick = function() {myFunction()};

                                function myFunction() {
                                    
                                    document.getElementById('tipo_consulta').value = 'consulta';
                                    
                                }
                            </script>
                        </td>
                        
                        
                    </tr>
                </div>
                
            </div>

            <div class="config_tabelas">
                <table class = "tabelas">
                <thead>
                <tr>
                    <th colspan="5" style = "text-align: center;"><?=$faltasCadastradas[0]['nome_vendedor'] ?? 'Nome Vendedor'?></th>
                </tr>
                </thead>
                    <colgroup span="2"></colgroup>
                    <tr>
                        <th>Data Ausência</th>
                        <th >Tipo de Falta</th>
                        <th >Respons. Cadastro</th>
                        <th >Data Cadastro</th>
                        <th >Descrição da Ausecia</th>
                    </tr>
                    <tr>
                        <?php 
                            if($faltasCadastradas[0]['cpf_vendedor']){
                                echo("<td>" .$faltasCadastradas[0]['data_falta'] . "</td>");
                                echo("<td>" .$faltasCadastradas[0]['tipo_ausencia'] . "</td>");
                                echo("<td>" .$faltasCadastradas[0]['responsavel_cadastro'] . "</td>");
                                echo("<td>" .$faltasCadastradas[0]['data_hora_cadastro'] . "</td>");
                                echo("<td>" .$faltasCadastradas[0]['descricao_ausencia'] . "</td>");
                            }
                        
                        ?>
                        
                    </tr>
                    <tr>
                        <?php 
                            if($faltasCadastradas[1]['cpf_vendedor']){
                                echo("<td>" .$faltasCadastradas[1]['data_falta'] . "</td>");
                                echo("<td>" .$faltasCadastradas[1]['tipo_ausencia'] . "</td>");
                                echo("<td>" .$faltasCadastradas[1]['responsavel_cadastro'] . "</td>");
                                echo("<td>" .$faltasCadastradas[1]['data_hora_cadastro'] . "</td>");
                                echo("<td>" .$faltasCadastradas[1]['descricao_ausencia'] . "</td>");
                            }
                        
                        ?>
                        
                    </tr>
                    <tr>
                        <?php 
                            if($faltasCadastradas[2]['cpf_vendedor']){
                                echo("<td>" .$faltasCadastradas[2]['data_falta'] . "</td>");
                                echo("<td>" .$faltasCadastradas[2]['tipo_ausencia'] . "</td>");
                                echo("<td>" .$faltasCadastradas[2]['responsavel_cadastro'] . "</td>");
                                echo("<td>" .$faltasCadastradas[2]['data_hora_cadastro'] . "</td>");
                                echo("<td>" .$faltasCadastradas[2]['descricao_ausencia'] . "</td>");
                            }
                        
                        ?>
                        
                    </tr>
                    <tr>
                        <?php 
                            if($faltasCadastradas[3]['cpf_vendedor']){
                                echo("<td>" .$faltasCadastradas[3]['data_falta'] . "</td>");
                                echo("<td>" .$faltasCadastradas[3]['tipo_ausencia'] . "</td>");
                                echo("<td>" .$faltasCadastradas[3]['responsavel_cadastro'] . "</td>");
                                echo("<td>" .$faltasCadastradas[3]['data_hora_cadastro'] . "</td>");
                                echo("<td>" .$faltasCadastradas[3]['descricao_ausencia'] . "</td>");
                            }
                        
                        ?>
                        
                    </tr>
                    <tr>
                        <?php 
                            if($faltasCadastradas[4]['cpf_vendedor']){
                                echo("<td>" .$faltasCadastradas[4]['data_falta'] . "</td>");
                                echo("<td>" .$faltasCadastradas[4]['tipo_ausencia'] . "</td>");
                                echo("<td>" .$faltasCadastradas[4]['responsavel_cadastro'] . "</td>");
                                echo("<td>" .$faltasCadastradas[4]['data_hora_cadastro'] . "</td>");
                                echo("<td>" .$faltasCadastradas[4]['descricao_ausencia'] . "</td>");
                            }
                        
                        ?>
                        
                    </tr>
                    <tr>
                        <?php 
                            if($faltasCadastradas[5]['cpf_vendedor']){
                                echo("<td>" .$faltasCadastradas[5]['data_falta'] . "</td>");
                                echo("<td>" .$faltasCadastradas[5]['tipo_ausencia'] . "</td>");
                                echo("<td>" .$faltasCadastradas[5]['responsavel_cadastro'] . "</td>");
                                echo("<td>" .$faltasCadastradas[5]['data_hora_cadastro'] . "</td>");
                                echo("<td>" .$faltasCadastradas[5]['descricao_ausencia'] . "</td>");
                            }
                        
                        ?>
                        
                    </tr>
                    <tr>
                        <?php 
                            if($faltasCadastradas[6]['cpf_vendedor']){
                                echo("<td>" .$faltasCadastradas[6]['data_falta'] . "</td>");
                                echo("<td>" .$faltasCadastradas[6]['tipo_ausencia'] . "</td>");
                                echo("<td>" .$faltasCadastradas[6]['responsavel_cadastro'] . "</td>");
                                echo("<td>" .$faltasCadastradas[6]['data_hora_cadastro'] . "</td>");
                                echo("<td>" .$faltasCadastradas[6]['descricao_ausencia'] . "</td>");
                            }
                        
                        ?>
                        
                    </tr>
                    <tr>
                        <?php 
                            if($faltasCadastradas[7]['cpf_vendedor']){
                                echo("<td>" .$faltasCadastradas[7]['data_falta'] . "</td>");
                                echo("<td>" .$faltasCadastradas[7]['tipo_ausencia'] . "</td>");
                                echo("<td>" .$faltasCadastradas[7]['responsavel_cadastro'] . "</td>");
                                echo("<td>" .$faltasCadastradas[7]['data_hora_cadastro'] . "</td>");
                                echo("<td>" .$faltasCadastradas[7]['descricao_ausencia'] . "</td>");
                            }
                        
                        ?>
                        
                    </tr>
                    
                </table>
                
            </div>
            <div class = "mensagens_erros">
                <?php include(TEMPLATE_PATH . '/mensagens_erros.php' ) ?>
            </div>               
            <div class = "card-header">
                <h5>Cadastro de Faltas:</h5>
            
            </div>
            <div class ="div_pesquisa ">
                <div class = "dados_pesquisa content-title">
                    <tr class ="tr_forma">  
                        <td class ="td_form">
                            <label class = "form-label"for="cpf_faltante">Cpf Vendedor    :</label>
                            
                            <input class = " input mr-2" type=text id = "cpf_faltante" name="cpf_faltante" 
                            placeholder = "       Apenas numeros">
                            <script type="text/javascript">
                                $("#cpf_faltante").mask("00000000000");
                            </script>
                        </td>
                        <td class ="td_form">
                            <label class = "form-label"for="data_falta">Data Falta    :</label>
                            
                            <input class = " input mr-2" type=text id = "data_falta" name="data_falta" 
                            placeholder = "       aaaa-mm-dd">
                            <script type="text/javascript">
                                $("#data_falta").mask("0000-00-00");
                            </script>    
                        </td>
                        
                    </tr>    
                </div>
                <div class = "dados_pesquisa content-title">
                    <tr class ="tr_forma">  
                        <td class ="td_form">
                            <label class = "form-label"for="descricao_falta">Descricão  :</label>
                            
                            <input class = " input-name mr-2" type=text maxlength="80" id = "descricao_falta" name="descricao_falta">
                            
                            
                        </td> 
                        <td class ="td_form">
                            <label class = "form-label"for="tipo_falta">Tipo de Ausência  :</label>
                            
                            <select class="mr-5" name="tipo_falta" id="tipo_falta">
                                <option value="1">ATESTADO MÉDICO</option>
                                <option value="2">FALTA INJUSTIFICADA</option>
                                <option value="3">DECLARAÇÃO (SEM ABONO FALTA)</option>
                                <option value="4">COMPENSAÇÃO</option>
                                
                            </select>
                        </td>
                        
                        
                        
                    </tr>    
                </div>
                
                
                
                
            </div>
        
        
             
            
        </form>

    </div>
    <div class = "card-footer d-flex justify-content-center">
        <button class = "btn btn-danger btn-lg icofont-rolling-eyes mr1 " type="submit" id="botao_cadastrar_falta" name="botao_cadastrar_falta" form="form_consultar_faltas" value="Submit"> Cadastrar Falta</button>
        <script>
            document.getElementById("botao_cadastrar_falta").onclick = function() {myFunction2()};

            function myFunction2() {
                
                document.getElementById('tipo_consulta').value = 'cadastrar_falta';
                
            }
        </script>                    
        
    </div>

</main>