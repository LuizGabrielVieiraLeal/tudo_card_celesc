<head>
<?php

$atendimento = 0;
$atendimento2 = 0;
$atendimento3 = 0;
//foreach($relacao_vendas_pendentes_arpovacao as $vendas):
//endforeach
?>
<link rel="stylesheet" href="assets/css/menu.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.11/jquery.mask.min.js"></script>

</head>
<main lang="pt-BR" class="content">
    <div class="content-title mb-4">
        <i class="icon icofont-search-stock mr-2" style= "color: #5bb398;"></i>
        <div>
            <h1>Gestão de Vendas Pendentes de Aprovação Supervisor</h1>
            <h2>Sistema de Gestão das vendas Pendentes</h2>
        </div>
    </div>
    <div class="card">
        <form action="#" method="post" id ="post_cosulta_cliente">
            <div class = "card-header">
                <h3>Preencha os Dados Para consultar:</h3>
                    
            </div>
            <div class ="div_pesquisa ">
                    <div class = "dados_pesquisa ">
                        <tr class ="tr_forma">
                            <td>
                                <label class = "form-label"for="supervisor">Equipe  :</label>
                                    <select name="supervisor">
                                    <?php
                                        while((count($equipes)-1)>$atendimento2){
                                            echo "<option value=\"" . $equipes[$atendimento2]['id'] . "\">" .  $equipes[$atendimento2]['nome_supervisor'] . "</option>";
                                            
                                            $atendimento2++;

                                        }
                                    ?>
                                        
                                    </select> 
                                
                            </td>

                            
                                
                            <td>
                                <label class = "form-label m-2"for="motivo_cancelamento">Motivo do Cancelamento:</label>
                                <select name="motivo_cancelamento">
                                    <?php
                                        foreach ($motivosPendencias as $motivo) {
                                            echo "<option value=\"{$motivo['Id']}\">{$motivo['motivo_cancelamento']}</option>";
                                        }
                                    ?>
                                        
                                    </select> 
                                
                            </td>
                            <td>
                                <input type="hidden" id="cadastrar_meta"name = "cadastrar_meta" > 
                            
                                <button  class = "btn btn-success btn-lg icofont-spinner-alt-5 ml-3 " id = "botao_consulta" name = "botao_consulta" type="submit" form="post_cosulta_cliente" value="Submit"> Pesquisar</button>
                                <script >
                                    document.getElementById("botao_consulta").onclick = function() {myFunction()};

                                    function myFunction() {
                                        document.getElementById('cadastrar_meta').value = 'consultaa';
                                        
                                    }
                                </script>
                            </td>
                            
                            
                        </tr>
                    </div>
                        
                </div>
                <div class = "card-header">
                    <h5>Dados e Registros do Cliente:</h5>
                
                </div>
                <table class = "table table-bordared table-striped table-hover">
                    <thead>
                        <th>Nome</th>
                        <th>CPFs</th>
                        <th>Data Venda</th>
                        <th>Supervisor</th>
                        <th>Mot. do Cancelamento</th>
                        <th>Ações</th>
                    </thead>
                    <tbody>
                        <?php foreach($relacao_vendas_pendentes_arpovacao as $vendas):?>
                                
                                    <?php 
                                        if($vendas['id_cliente']>=1){
                                            echo("<tr>");
                                            echo("<td>$vendas[nome]</td>");
                                            echo("<td>$vendas[cpf]</td>");
                                            echo("<td>$vendas[data_venda]</td>");
                                            echo("<td>$vendas[supervisor]</td>");
                                            echo("<td>$vendas[motivo_cancelamento]</td>");
                                            echo("<td>                        
                                                    <a href=\"controller_cancelamento_desfazer.php?update=$vendas[cpf]\" 
                                                    class=\"botao_aparecer btn btn-success rounded-circle mr-2\"
                                                    data-bs-toggle=\"tooltip\" title=\"Aprovar\">
                                                        <i class=\"icofont-check\"></i>
                                                    </a>
                                                    <a href=\"controller_cancelamento_definitivo.php?update=$vendas[cpf]\" 
                                                    class=\"botao_aparecer btn btn-danger rounded-circle mr-2\"
                                                    data-bs-toggle=\"tooltip\" title=\"Cancelar\">
                                                        <i class=\"icofont-close\"></i>
                                                    </a>    
                                                </td></tr>");

                                        }

                                            
                                                
                                                    
                                        
                                    
                                ?>   
                                                        
                            
                        <?php endforeach ?>   
                    </tbody>
                </table>
        </form>
    </div>
    

</main>