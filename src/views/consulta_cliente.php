

<head>

    <link rel="stylesheet" href="assets/css/menu.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.11/jquery.mask.min.js"></script>

</head>


<main lang="pt-BR" class="content">
    <div class="content-title mb-4">
        <i class="icon icofont-contacts mr-2" style= "color: #5bb398;"></i>
        <div>
            <h1>Consulta Cliente</h1>
            <h2>Sistema de consulta o histórico dos clientes</h2>
        </div>
    </div>
    <div class="card">
        <div class = "card-header">
            <h3>Preencha uma das formas de consulta:</h3>

        </div>

        <form action="#" method="post" id ="post_cosulta_cliente">
            <div class ="div_pesquisa ">
                <div class = "dados_pesquisa ">
                    <tr class ="tr_forma">
                        <td>
                            <label class = "form-label"for="campo_cpf">CPF  :</label>
                            <input class = " input mr-2" type=text placeholder = "     Apenas Numeros" id = "campo_cpf" name="campo_cpf" value="<?=$consultaClienteCpf['cpf'] ?? '' ?>">
                            <script type="text/javascript">
                                $("#campo_cpf").mask("00000000000");
                            </script>
                        </td>
                        <td>
                            <label class = "form-label"for="unidade_consumidora">Unidade Consumidora  :</label>
                            <input class = " input mr-2" type=text placeholder = "     Apenas Numeros" id = "unidade_consumidora" name="unidade_consumidora" value ="<?=$consultaClienteCpf['unidade_consumidora'] ?? '' ?>"  >
                            <script type="text/javascript">
                                $("#unidade_consumidora").mask("0000000000");
                            </script>
                        </td>
                        <td>
                            <button  class = "btn btn-success btn-lg icofont-spinner-alt-5 ml-3 " type="submit" form="post_cosulta_cliente" value="Submit"> Pesquisar</button>
                        </td>
                        <td >
                            <a href="controller_editar_dados_cliente.php?update= <?=$consultaClienteCpf['cpf'] ?? '' ?> " class = "botao_aparecer btn btn-warning btn-secondary ml-5 ">
                                <i class="icofont-pen ">Editar</i>
                            </a>
                        </td>

                    </tr>
                </div>

            </div>
            <div class = "card-header">
                <h5>Dados e Registros do Cliente:</h5>

            </div>
            <div class = "dados_pesquisa ">
                <tr class ="tr_forma">
                    <td class ="td_form">
                        <label class = "form-label"for="nome_cliente">  Nome Cliente  :</label>

                        <input class = " input-name mr-2" type=text id = "nome_cliente" name="nome_cliente" value="<?=$consultaClienteCpf['nome_cliente'] ?? '' ?>" >
                    </td>
                    <td class ="td_form">
                        <label class = "form-label"for="situacao">Situação  :</label>

                        <input class = " input mr-2" type=text id = "situacao" name="situacao"value ="<?=$consultaClienteCpf['situacao'] ?? '' ?>" >
                    </td>
                    <td class ="td_form">
                        <label class = "form-label"for="data_venda">Venda  :</label>

                        <input class = " input mr-2" type=text id = "data_venda" name="data_venda" value ="<?=$consultaClienteCpf['data_venda'] ?? '' ?>"   >
                    </td>
                </tr>
            </div>
            <div class = "dados_pesquisa content-title">
                <tr class ="tr_forma">
                    <td class ="td_form">
                        <label class = "form-label"for="data_cancelamento">Cancelamento :</label>

                        <input class = " input mr-2" type=text id = "data_cancelamento" name="data_cancelamento" value = "<?=$consultaClienteCpf['data_cancelamento'] ?? '' ?>"  >
                    </td>

                    <td class ="td_form">
                        <label class = "form-label"for="motivo_cancelamento">Motivo Cancelamento  :</label>

                        <input class = " input-name mr-2" type=text id = "motivo_cancelamento" name="motivo_cancelamento" value = "<?=$consultaClienteCpf['motivo_cancelamento'] ?? '' ?>">
                    </td>
                    


                </tr>

            </div>
            <div class = "dados_pesquisa content-title">
                <tr class ="tr_forma">
                    <td class ="td_form">
                        <label class = "form-label"for="vendedor">Vendedor :</label>

                        <input class = " input-name mr-2" type=text id = "vendedor" name="vendedor" value = "<?=$consultaClienteCpf['vendedor'] ?? '' ?>"  >
                    </td>

                    <td class ="td_form">
                        <label class = "form-label"for="responsavel_cancelamento">Resp. pelo Cancelamento  :</label>

                        <input class = " input-name mr-2" type=text id = "responsavel_cancelamento" name="responsavel_cancelamento"value ="<?=$consultaClienteCpf['responsavel_cancelamento'] ?? '' ?>" >
                    </td>


                </tr>

            </div>
            <div class = "dados_pesquisa content-title">
                <label class = "form-label"for="observacoes">Detalhes de Contatos :</label>
                <td class ="td_form">
                    <textarea name="observacoes" id="observacoes" cols="130" rows="10">
                    <?php
                    if($consultaAtendimentos['id_cliente']==99999999999){
                        echo("SEM ATEDIMENTO REGISTRADO");
                    }else{

                        foreach($consultaAtendimentos as $atendimento){

                            if(!empty($atendimento['id_cliente'])){
                                $idCancelamento = $atendimento['id_cancelamento'] ?? 'Sem info.';
                                echo("-----------Atendimento --------------  \n  
                            Id do Cliente = {$atendimento['id_cliente']};
                            Id do cancelamento = {$idCancelamento};
                            Motivo do Atendimento = {$atendimento['motivo_atendimento']};
                            Tel. Contato Recebido = {$atendimento['telefone_contato_recebido']};
                            Nome do Resp. Contato = {$atendimento['nome_contato_recebido']};
                            User de Atendimento = {$atendimento['user_responsavel']};
                            Mot. Cancelamento = {$atendimento['motivo_cancelamento']};
                            Descr. do Atedimento = {$atendimento['descricao_atendimento']};
                            Data do Atendimento = {$atendimento['data_hora_atendimento']}; 
                                                 ");

                            }
                        }

                    }

                    ?>
                    </textarea>
                </td>

            </div>
        </form>

    </div>

</main>