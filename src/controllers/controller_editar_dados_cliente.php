<?php
session_start();
requireValidSession(); // validando sessao

$CpfClienteMonitoria = (int) $_GET["update"];


if ($CpfClienteMonitoria > 1) {
    
    $dadosClienteParaEdicao = model_consulta_cliente_celesc::pegarDadosConsultaCpf(model_consulta_cliente_celesc::seguranca($CpfClienteMonitoria));
}



if ($_POST["editar_dados"]) {
    $tipo_consulta = $_POST["editar_dados"];
}

if ($tipo_consulta == "editar") {
    if (strlen($_POST["cpf"]) == 11) {
        $cpf = $_POST["cpf"];

        if (strlen($_POST["nome_cliente"]) >= 10) {
            $nome_cliente = $_POST["nome_cliente"];

            if (strlen($_POST["data_nascimento"]) == 10) {
                $data_nascimento = $_POST["data_nascimento"];

                if (strlen($_POST["unidade_consumidora"]) > 5) {
                    $unidade_consumidora = $_POST["unidade_consumidora"];

                    if (strlen($_POST["cidade"]) >= 4) {
                        $cidade = $_POST["cidade"];

                        if (strlen($_POST["cep"]) == 8) {
                            $cep = $_POST["cep"];

                            if (strlen($_POST["observacoes_gerais"]) >= 20) {
                                $observacoes_gerais =
                                    $_POST["observacoes_gerais"];

                                // registar um sac de log

                                $dados2 = [
                                    "id_cliente" => model_consulta_cliente_celesc::seguranca(
                                        $dadosClienteParaEdicao[0]["id_cliente"]
                                    ),
                                    "id_motivo_cancelamento" => 18,
                                    "id_motivo_atendimento" => 6,
                                    "telefone_contato" => "48999999999",
                                    "responsavel_contato" =>
                                        "PROCESSO INTERNO Edição Dados",
                                    "descricao" => model_consulta_cliente_celesc::seguranca(
                                        $observacoes_gerais
                                    ),
                                    "id_responsavel_cancelamento" => model_consulta_cliente_celesc::seguranca(
                                        $_SESSION["user"]->id
                                    )
                                    
                                ];
                                $dados = [
                                    "id_cliente" =>
                                        $dadosClienteParaEdicao[0][
                                        "id_cliente"
                                        ],
                                    "nome" => $nome_cliente,
                                    "cpf" => $cpf,
                                    "uc" => $unidade_consumidora,
                                    "cidade" => $cidade,
                                    "cep" => $cep,
                                    "data_nascimento" => $data_nascimento,
                                ];

                                $registroSac = model_insert_registro_sac::InsertSACClienteCelesc(
                                    $dados2
                                );
                                // atualizar dados do cliente

                                echo("editou dados cliente");
                                $AtualizarCliente = model_clientes::atualizarDadosCLientes(
                                    $dados
                                );
                                // uc
                                $AtualizarUC = model_clientes::atualizarDadosUc(
                                    $dados
                                );

                                // endereço

                                $AtualizarEndereco = model_clientes::atualizarDadosEndereco(
                                    $dados
                                );

                                if (strpos($registroSac, "error") == true) {
                                    $erros = [
                                        "mensagem" =>
                                            "Erro ao inserir Registro Log!" .
                                            $registroSac,
                                    ];
                                } else {
                                    if (
                                        strpos($AtualizarCliente, "error")
                                    ) {
                                        $erros = [
                                            "mensagem" =>
                                                "Erro ao inserir Registro Log!" .
                                                $AtualizarCliente,
                                        ];
                                    } else {
                                        if (
                                            strpos($AtualizarUC, "error")
                                        ) {
                                            $erros = [
                                                "mensagem" =>
                                                    "Erro ao inserir Registro Log!" .
                                                    $AtualizarUC,
                                            ];
                                        } else {
                                            if (
                                                strpos(
                                                    $AtualizarEndereco,
                                                    "error"
                                                )
                                            ) {
                                                $erros = [
                                                    "mensagem" =>
                                                        "Erro ao inserir Registro Log!" .
                                                        $AtualizarEndereco,
                                                ];
                                            } else {
                                                $erros = [
                                                    "mensagem" =>
                                                        "Dados Atualizados com Sucesso!",
                                                ];
                                            }
                                        }
                                    }
                                }
                            } else {
                                $erros = [
                                    "mensagem" =>
                                        "Favor Justificar a edição com mais Detalhes!",
                                ];
                            }
                        } else {
                            $erros = [
                                "mensagem" =>
                                    "Favor Preencher o CEP com 8 digitos e somente numeros!",
                            ];
                        }
                    } else {
                        $erros = [
                            "mensagem" =>
                                "Favor Preencher a Cidade do cliente com no minimo 4 digitos !",
                        ];
                    }
                } else {
                    $erros = [
                        "mensagem" =>
                            "Favor Preencher a Unidade Consumidora com no minimo 5 digitos!",
                    ];
                }
            } else {
                $erros = [
                    "mensagem" =>
                        "Favor Preencher a Data de Nascimento Corretamente !",
                ];
            }
        } else {
            $erros = [
                "mensagem" =>
                    "Favor Preencher o Nome do cliente com no minimo 10 digitos !",
            ];
        }
    } else {
        $erros = [
            "mensagem" =>
                "Favor Preencher o CPf com 11 digitos e somente numeros!",
        ];
    }
}
    

loadTemplateView("clientes_editar_dados", [
    "dadosClienteParaEdicao" => $dadosClienteParaEdicao,
    "erros" => $erros,
]);

