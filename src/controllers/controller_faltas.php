<?php
session_start();
requireValidSession(); // validando sessao

if ($_POST["cpf"]) {
    $cpf = $_POST["cpf"];
    $dias = $_POST["tempo_consulta"];

    $faltasCadastradas = model_controle_faltas::FaltasCadastradasCPF(
        $cpf,
        $dias
    );
}

// cosulta de faltas
if ($_POST["nome_vendedor"]) {
    $nomeVendedor = $_POST["nome_vendedor"];
    $dias = $_POST["tempo_consulta"];

    $faltasCadastradas = model_controle_faltas::FaltasCadastradasNomeVendedor(
        $nomeVendedor,
        $dias
    );
}

if ($_POST["tipo_consulta"]) {
    $tipo_consulta = $_POST["tipo_consulta"];
}
if ($tipo_consulta == "cadastrar_falta") {
    if (strlen($_POST["cpf_faltante"]) == 11) {
        $cpf = $_POST["cpf_faltante"];

        if (strlen($_POST["data_falta"]) == 10) {
            $data_falta = $_POST["data_falta"];

            if (strlen($_POST["descricao_falta"]) > 10) {
                $descricao_falta = $_POST["descricao_falta"];
                $tipo_falta = $_POST["tipo_falta"];
                $id_responsavel_cancelamento = $_SESSION["user"]->id;

                $dados = [
                    "cpf" => model_consulta_cliente_celesc::seguranca($cpf),
                    "data_falta" => model_consulta_cliente_celesc::seguranca(
                        $data_falta
                    ),
                    "descricao_falta" => model_consulta_cliente_celesc::seguranca(
                        $descricao_falta
                    ),
                    "tipo_falta" => model_consulta_cliente_celesc::seguranca(
                        $tipo_falta
                    ),
                    "id_responsavel_cancelamento" => model_consulta_cliente_celesc::seguranca(
                        $id_responsavel_cancelamento
                    ),
                ];

                if(ModelVendedor::contar("cpf='$cpf'") > 0) {
                    $resultado = model_controle_faltas::CadastrarFaltas($dados);
                } else {
                     $erros = [
                        "mensagem" =>
                            "O vendedor com o cpf '$cpf' não existe ou ainda não foi cadastrado.",
                    ];
                }

                if (gettype($resultado) == "integer") {
                    $erros = ["sucesso" => "Ausência Cadastrada com Sucesso!"];
                } else {
                    $erros = ["mensagem" => $resultado];
                }
            } else {
                $erros = [
                    "mensagem" =>
                        "Favor Preencher a Descrição de forma Detalhada!",
                ];
            }
        } else {
            $erros = [
                "mensagem" => "Favor Preencher a Data de Falta Corretamente!",
            ];
        }
    } else {
        $erros = [
            "mensagem" =>
                "Favor Preencher o CPf de Cadastro da Falta Corretamente!",
        ];
    }
}

if ($_SESSION["user"]->cargo != 5 and $_SESSION["user"]->cargo != 6) {
    loadTemplateView("faltas", [
        "faltasCadastradas" => $faltasCadastradas,
        "erros" => $erros,
    ]);
} else {
    loadTemplateView("tela_inicial");
}