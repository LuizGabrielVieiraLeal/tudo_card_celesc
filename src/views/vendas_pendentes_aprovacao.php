<head>
<?php

$atendimento = 0;
//foreach($relacao_vendas_pendentes_arpovacao as $vendas):
//endforeach
?>
<link rel="stylesheet" href="assets/css/menu.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.11/jquery.mask.min.js"></script>

</head>
<main lang="pt-BR" class="content">
    <div class="content-title mb-4">
        <i class="icon icofont-users-social mr-2" style= "color: #5bb398;"></i>
        <div>
            <h1>Gestão de Vendas Pendentes de Aprovação</h1>
            <h2>Sistema de Gestão de Aprovações</h2>
        </div>
    </div>
    
    <table class = "table table-bordared table-striped table-hover">
        <thead>
            <th>Nome</th>
            <th>CPF</th>
            <th>Data Venda</th>
            <th>Supervisor</th>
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
                            echo("<td>                        
                                    <a href=\"controller_monitoria_aprovar_cliente.php?update=$vendas[cpf]\" 
                                    class=\"botao_aparecer btn btn-success rounded-circle mr-2\" 
                                    title=\"Aprovar\">
                                        <i class=\"icofont-check\"></i>
                                    </a>
                                    <a href=\"controller_cancelar_cliente.php?update=$vendas[cpf]\" 
                                    class=\"botao_aparecer btn btn-danger rounded-circle mr-2\" 
                                    title=\"Cancelar\">
                                        <i class=\"icofont-close\"></i>
                                    </a>    
                                </td></tr>");
    
                        }
                            
                                
                                     
                        
                       
                     ?>   
                                        
                
            <?php endforeach ?>   
        </tbody>
    </table>

</main>