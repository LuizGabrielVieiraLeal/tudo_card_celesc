<head>
<?php

$laco = 0;

?>
<link rel="stylesheet" href="assets/css/menu.css">
</head>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.11/jquery.mask.min.js"></script>


<main lang="pt-BR" class="content">
    <div class="content-title mb-4">
        <i class="icon icofont-coffee-mug mr-2" style= "color: #5bb398;"></i>
        <div>
            <h1>Cadastrar Feriados e Descontos de Meta</h1>
            <h2>Sistema para Cadastro e Feriados e descontos de Metas Operacionais</h2>
        </div>
    </div>
    <div class="card">
        <div class = "card-header">
            <h3>Preencha uma das formas de consulta:</h3>
            
        </div>
        
        <form action="#" method="post" id ="form_cadastrar_feriados">
            <div class ="div_pesquisa ">
                <div class = "dados_pesquisa content-title">
                    <tr class ="tr_forma">
                        <td>
                        
                            <label class = "form-label"for="mes_ano">Mês/Ano  :</label>
                            <input class = " input mr-2" type=text id = "mes_ano" name="mes_ano" placeholder = "          aaaa-mm">
                            <script type="text/javascript">
                                $("#mes_ano").mask("0000-00");
                            </script>
                        </td>
                        <input type="hidden" id="cadastrar_feriado"name = "cadastrar_feriado" > 
                        
                        <td>
                            <button class = "btn btn-success btn-lg icofont-spinner-alt-5 ml-5 " name = "botao_consulta_feriado" id = "botao_consulta_feriado" type="submit" form="form_cadastrar_feriados" value="Submit"> Consultar</button>
                            <script >
                                document.getElementById("botao_consulta_feriado").onclick = function() {myFunction()};

                                function myFunction() {
                                    document.getElementById('cadastrar_feriado').value = 'consulta';
                                    
                                }
                            </script>
                        </td>
                        
                        
                    </tr>
                </div>
                
            </div>

            <div class="config_tabelas">
                <table class = "tabelas">
                <thead>
                    <tr><th colspan="5">Feriados e Descontos de Metas</th></tr>
                </thead>
                    <colgroup span="2"></colgroup>
                    <tr>
                        <th>Mês Referencia</th>
                        <th >Datas Cadastradas</th>
                        <th >Descrição</th>
                        <th >Data do Registro</th>
                        <th >Resp. Pelo Cadastro</th>
                        
                    </tr>
                    <tr>
                        <?php 
                            if($feriadosCadastrados[0]['mes_referencia']){
                                echo("<td>" .$feriadosCadastrados[0]['mes_referencia'] . "</td>");
                                echo("<td>" .$feriadosCadastrados[0]['data_evento'] . "</td>");
                                echo("<td>" .$feriadosCadastrados[0]['descricao'] . "</td>");
                                echo("<td>" .$feriadosCadastrados[0]['data_hora_registro'] . "</td>");
                                echo("<td>" .$feriadosCadastrados[0]['user_responsavel'] . "</td>");
                            }
                        
                        ?>

                    </tr>
                    <tr>
                    <?php 
                            if($feriadosCadastrados[1]['mes_referencia']){
                                echo("<td>" .$feriadosCadastrados[1]['mes_referencia'] . "</td>");
                                echo("<td>" .$feriadosCadastrados[1]['data_evento'] . "</td>");
                                echo("<td>" .$feriadosCadastrados[1]['descricao'] . "</td>");
                                echo("<td>" .$feriadosCadastrados[1]['data_hora_registro'] . "</td>");
                                echo("<td>" .$feriadosCadastrados[1]['user_responsavel'] . "</td>");
                            }
                        
                        ?>
                       
                    </tr>
                    <tr>
                    <?php 
                            if($feriadosCadastrados[2]['mes_referencia']){
                                echo("<td>" .$feriadosCadastrados[2]['mes_referencia'] . "</td>");
                                echo("<td>" .$feriadosCadastrados[2]['data_evento'] . "</td>");
                                echo("<td>" .$feriadosCadastrados[2]['descricao'] . "</td>");
                                echo("<td>" .$feriadosCadastrados[2]['data_hora_registro'] . "</td>");
                                echo("<td>" .$feriadosCadastrados[2]['user_responsavel'] . "</td>");
                            }
                        
                        ?>
                       
                    </tr>
                    <tr>
                    <?php 
                            if($feriadosCadastrados[3]['mes_referencia']){
                                echo("<td>" .$feriadosCadastrados[3]['mes_referencia'] . "</td>");
                                echo("<td>" .$feriadosCadastrados[3]['data_evento'] . "</td>");
                                echo("<td>" .$feriadosCadastrados[3]['descricao'] . "</td>");
                                echo("<td>" .$feriadosCadastrados[3]['data_hora_registro'] . "</td>");
                                echo("<td>" .$feriadosCadastrados[3]['user_responsavel'] . "</td>");
                            }
                        
                        ?>
                       
                    </tr>
                    <tr>
                    <?php 
                            if($feriadosCadastrados[4]['mes_referencia']){
                                echo("<td>" .$feriadosCadastrados[4]['mes_referencia'] . "</td>");
                                echo("<td>" .$feriadosCadastrados[4]['data_evento'] . "</td>");
                                echo("<td>" .$feriadosCadastrados[4]['descricao'] . "</td>");
                                echo("<td>" .$feriadosCadastrados[4]['data_hora_registro'] . "</td>");
                                echo("<td>" .$feriadosCadastrados[4]['user_responsavel'] . "</td>");
                            }
                        
                        ?>
                       
                    </tr>
                    
                    
                    
                    
                </table>
                
            </div>
            <div class = "mensagens_erros">
                <?php include(TEMPLATE_PATH . '/mensagens_erros.php' ) ?>
            </div>
            <div class = "card-header">
                <h5>Cadastro de Feriados:</h5>
            
            </div>
            <div class ="div_pesquisa ">
                <div class = "dados_pesquisa content-title">
                    <tr class ="tr_forma">  
                        <td class ="td_form">
                            <label class = "form-label"for="data_cad_feriado">Data de Feriado  :</label>
                            
                            <input class = " input mr-2" type=text id = "data_cad_feriado" name="data_cad_feriado" 
                            placeholder = "         aaaa-mm-dd">
                            <script type="text/javascript">
                                $("#data_cad_feriado").mask("0000-00-00");
                            </script>

                            <label class = "form-label"for="descricao"> Descrição do Dia  :</label>
                            <input class = " input-name mr-2" type=text id = "descricao" name="descricao" >
                        </td>
                        
                        
                        
                    </tr>    
                </div>
                
            </div>
        
        
             
            
        </form>

    </div>
    <div class = "card-footer d-flex justify-content-center">
        
        

            <button class = "btn btn-success btn-lg icofont-coffee-mug mr-5" name = "botao_cadastrar_feriado" id = "botao_cadastrar_feriado" type="submit" form="form_cadastrar_feriados" value="Submit"> Cadastrar Feriado</button>
            <script >
                document.getElementById("botao_cadastrar_feriado").onclick = function() {myFunction2()};

                function myFunction2() {
                    document.getElementById('cadastrar_feriado').value = 'cadastrar_feriado';
                    
                }
            </script>

        
    </div>

</main>