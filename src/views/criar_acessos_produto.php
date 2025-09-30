<head>

<link rel="stylesheet" href="assets/css/menu.css">
</head>


<main lang="pt-BR" class="content">
    <div class="content-title mb-4">
        <i class="icon icofont-binary mr-2" style= "color: #5bb398;"></i>
        <div>
            <h1>Criar Acessos TOPMED</h1>
            <h2>Sistema de Liberação dos Acesos para o Cliente</h2>
        </div>
    </div>
    <div class="card">
        <div class = "card-header">
            <h3>Preencha uma das formas de consulta:</h3>
            
        </div>
        
        <form action="#" method="post">
            <div class ="div_pesquisa ">
                <div class = "dados_pesquisa ">
                    <tr class ="tr_forma">
                        <td>
                            <label class = "form-label"for="cpf">CPF  :</label>
                            <input class = " input mr-2" type=text id = "cpf" name="cpf" >
                        </td>
                        <td>
                            <label class = "form-label"for="unidade_consumidora">Unidade Consumidora  :</label>
                            <input class = " input mr-2" type=text id = "unidade_consumidora" name="unidade_consumidora">
                        </td>
                        <td>
                            <a href="???" class = "btn btn-success btn-lg ml-5">
                            <i class = "icofont-spinner-alt-5 mr1"></i>
                            Consultar
                        </a>
                        </td>
                        
                        
                    </tr>
                </div>
                
            </div>
            <div class = "card-header">
                <h5>Dados e Registros do Cliente:</h5>
            
            </div>
            <div class ="div_pesquisa ">
                <div class = "dados_pesquisa content-title">
                    <tr class ="tr_forma">  
                        <td class ="td_form">
                            <label class = "form-label"for="nome_cliente">Nome Cliente  :</label>
                            
                            <input class = " input-name mr-2" type=text id = "nome_cliente" name="nome_cliente" >
                        </td>
                        <td class ="td_form">
                            <label class = "form-label"for="situacao">Situação  :</label>
                            
                            <input class = " input mr-2" type=text id = "situacao" name="situacao">
                        </td>
                        <td class ="td_form">
                            <label class = "form-label"for="data_venda">Data Venda  :</label>
                            
                            <input class = " input mr-2" type=text id = "data_venda" name="data_venda">
                        </td> 
                    </tr>    
                </div>
                <div class = "dados_pesquisa content-title">
                    <tr class ="tr_forma">  
                        <td class ="td_form">
                            <label class = "form-label"for="possui_acesso">Possui Acesso  :</label>
                            
                            <input class = " input mr-2" type=text id = "possui_acesso" name="possui_acesso" >
                        </td>
                        <td class ="td_form">
                            <label class = "form-label"for="data_liberacao_acesso">Data Liberação Acesso  :</label>
                            
                            <input class = " input mr-2" type=text id = "data_liberacao_acesso" name="data_liberacao_acesso">
                        </td>
                        
                    </tr>    
                </div>
                <div class = "dados_pesquisa content-title">
                    <tr class ="tr_forma">  
                        <td class ="td_form">
                            <label class = "form-label"for="quem_liberou">Quem Liberou Acesso  :</label>
                            
                            <input class = " input mr-2" type=text id = "possui_acesso" name="possui_acesso" >
                        </td>
                        <td class ="td_form">
                            <label class = "form-label"for="data_cancelamento_acesso">Data Cancelamento Acesso  :</label>
                            
                            <input class = " input mr-2" type=text id = "data_cancelamento_acesso" name="data_cancelamento_acesso">
                        </td>
                        
                    </tr>    
                </div>
                <div class = "card-header">
                    <h5>Gerar acessos TOPMED:</h5>
            
                </div>
                <div class = "dados_pesquisa content-title">
                    <tr class ="tr_forma">  
                        
                        <td class ="td_form">
                            <label class = "form-label"for="produto_liberado">Escolha o Produto  :</label>
                            
                            <select class="mr-2" name="produto_liberado" id="produto_liberado">
                                <option value="bota">CLINICO GERAL, NUTRI E PSICÓLOGO </option>
                                
                            </select>
                        </td>
                         
                        
                        
                    </tr>    
                </div>
                
            </div>
        
        
             
            
        </form>

    </div>
    <div class = "card-footer d-flex justify-content-center">
        
        <a href="???" class = "btn btn-success btn-lg mr-5">
            <i class = "icofont-binary mr1"></i>
            Gerar Acesso
        </a>
        <a href="???" class = "btn btn-danger btn-lg">
            <i class = "icofont-ban mr1"></i>
            Cancelar Acesso
        </a>
    </div>

</main>