<?php
session_start();
requireValidSession(); // validando sessao

if ($_POST["cpf"]) {
    $cpf = $_POST["cpf"];
}
if ($_POST["unidade_consumidora"]) {
    $uc = $_POST["unidade_consumidora"];
}

if ($_POST["consulta"]) {
    $botao_apertado = $_POST["consulta"];
}

$CpfClienteMonitoria = (int) $_GET["update"];

if ($CpfClienteMonitoria > 1) {
    $consultaCliente = model_consulta_cliente_celesc::pegarDadosConsultaCpf(
        model_consulta_cliente_celesc::seguranca($CpfClienteMonitoria)
    );
}


if (strlen($cpf) == 11) {
    $consultaCliente = model_consulta_cliente_celesc::pegarDadosConsultaCpf(
        model_consulta_cliente_celesc::seguranca($cpf)
    );
}

/*if (strlen($uc) >= 5 && strlen($uc) <= 10) {
    $consultaCliente = model_consulta_cliente_celesc::pegarDadosConsultaUc(
        model_consulta_cliente_celesc::seguranca($uc)
    );
}*/

$motivosCancelamentos = model_motivos_cancelamentos::pegarDadosMotivosCancelamentos();

if($_POST  && !isset($_POST['botao_consulta'])) {
    $cliente = ModelCliente::findByCPF($_POST['cpf']);
    $cancelado = model_insert_cancelamentos::checkCancellation($cliente['id']);

    if(!$cancelado) {
        if (strlen($_POST["telefone_contato"]) == 15) {
            // se o telefone de contato foi registrado
            $telefone_contato = $_POST["telefone_contato"];

            if (strlen($_POST["nome_contato"]) > 6) {
                // se o nome de contato for maior que 6
                $nome_contato = $_POST["nome_contato"];

                if (strlen($_POST["observacoes_gerais"]) > 10) {
                    $observacoes_gerais = $_POST["observacoes_gerais"];
                    $id_responsavel_atendimento = $_SESSION["user"]->id;
                    $id_motivo_cancelamento = $_POST['motivo_cancelamento'];

                    $dados = [
                        "id_cliente" => model_consulta_cliente_celesc::seguranca(
                            $cliente['id']
                        ),
                        "id_motivo_cancelamento" => model_consulta_cliente_celesc::seguranca(
                            $id_motivo_cancelamento
                        ),
                        "id_motivo_atendimento" => 5, // cancelar cliente
                        "telefone_contato" => model_consulta_cliente_celesc::seguranca(
                            $telefone_contato
                        ),
                        "responsavel_contato" => model_consulta_cliente_celesc::seguranca(
                            $nome_contato
                        ),
                        "descricao" => model_consulta_cliente_celesc::seguranca(
                            $observacoes_gerais
                        ),
                        "id_responsavel_atendimento" => model_consulta_cliente_celesc::seguranca(
                            $id_responsavel_atendimento
                        ),
                    ];

                    $resultado = model_insert_cancelamentos::InsertCancelamentoClienteCelesc(
                        $dados
                    );


                    $registroSac = model_insert_registro_sac::InsertSACClienteCelesc(
                        $dados
                    );

                    if (gettype($resultado) == "integer") {
                        $erros = [
                            "sucesso" => "Cliente Cancelado com Sucesso!",
                        ];
                    } else {
                        $erros = ["mensagem" => $resultado];
                    }

                } else {
                    $erros = [
                        "mensagem" =>
                            "Favor Registrar Detalhadamente o SAC ou Cancelamento",
                    ];
                }
            } else {
                $erros = [
                    "mensagem" =>
                        "Favor Registrar o Nome e Sobrenome da Pessoa que Ligou!",
                ];
            }
        } else {
            $erros = [
                "mensagem" =>
                    "O Telefone de Contato não Foi Preenchido Corretamente!",
            ];
        }
    } else {
        $erros = [
            "mensagem" =>
                "Este cliente já está cancelado.",
        ];
    }
}

$id_cliente = $consultaCliente->id_cliente;
$isCancelled = isset($consultaCliente) && isset($consultaCliente['situacao']) && strtolower($consultaCliente['situacao']) === 'inativo' ? true : false;

loadTemplateView("cancelar_cliente", [
    "consultaCliente" => $consultaCliente,
    "motivosCancelamentos" => $motivosCancelamentos,
    "erros" => $erros,
    "is_cancelled" => $isCancelled,
]);