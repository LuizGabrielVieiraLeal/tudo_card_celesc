<?php
session_start();
requireValidSession(); // validando sessao

// baixando a lista de operações
$relacaoOperacoes = model_operacional::relacaoOperacoes();

// baixando a lista de supervisores
$relacaoSupervisores = model_operacional::relacaoSupervisores();





if ($_POST["mes_ano"]) {
    $ano = substr($_POST["mes_ano"], -7, 4);
    $mes = substr($_POST["mes_ano"], -2, 2);
    $operacao = $_POST["operacao"];
    $supervisor = $_POST["supervisor"];
    $metaCadastrada = model_operacional::metasCadastradas(
        $ano,
        $mes,
        $operacao,
        $supervisor
    );
    //print_r($metaCadastrada);
   
}





if ($_POST["cadastrar_meta"]) {
    $botao_apertado = $_POST["cadastrar_meta"];
}
$is_botao_apertado = isset($_POST["edit_cadastrar"]);

// faz o processo de cadastrar a meta
if ($botao_apertado == "cadastrar_meta") {
    // verifica se o botao de cadastrar meta foi apertado

    if (strlen($_POST["ano_mes_cad_meta"]) == 7 || $is_botao_apertado) {
        // se o ano-mes foi preenchido corretamente

        $ano_mes_cad_meta = $_POST["ano_mes_cad_meta"] . "-01"; //aaaa-mm-cancelamento_definitivo.php

        if (strlen($_POST["meta_2_5"]) == 3) {
            // se o meta_2_5 possui 3 digitos
            $meta_2_5 = $_POST["meta_2_5"];

            if (strlen($_POST["meta_3_0"]) == 3) {
                $meta_3_0 = $_POST["meta_3_0"];

                if (strlen($_POST["meta_3_7"]) == 3) {
                    $meta_3_7 = $_POST["meta_3_7"];

                    if (
                        strlen($_POST["dias_uteis"]) == 2 &&
                        $_POST["dias_uteis"] < 25
                    ) {
                        $dias_uteis = $_POST["dias_uteis"];
                        $id_responsavel_atendimento = $_SESSION["user"]->id;
                        $dados = [
                            "ano_mes_cad_meta" => $ano_mes_cad_meta,
                            "supervisor" => $_POST["supervisor_cad"],
                            "operacao" => $_POST["operacao"],
                            "meta_2_5" => $meta_2_5,
                            "meta_3_0" => $meta_3_0,
                            "meta_3_7" => $meta_3_7,
                            "dias_uteis" => $dias_uteis,
                            "id_responsavel_atendimento" => $id_responsavel_atendimento,
                        ];

                        if (isset($_POST["id_cadastro"])) {
                            $resultado = model_operacional::updateCadastroMetaEnelEquipes(
                                $dados,
                                $_POST["id_cadastro"]
                            );
                        } else {
                            $resultado = model_operacional::insertCadastroMetaEnelEquipes(
                                $dados
                            );
                        }

                        if (gettype($resultado) == "integer") {
                            $erros = [
                                "sucesso" => "Meta Cadastrada com Sucesso!",
                            ];
                        } else {
                            $erros = ["mensagem" => $resultado];
                        }
                    } else {
                        $erros = [
                            "mensagem" =>
                                "Favor Preencher os Dias Uteis do Mês !",
                        ];
                    }
                } else {
                    $erros = [
                        "mensagem" =>
                            "Favor Registrar a Meta 3,7 com 3 Digitos!",
                    ];
                }
            } else {
                $erros = [
                    "mensagem" => "Favor Registrar a Meta 3,0 com 3 Digitos!",
                ];
            }
        } else {
            $erros = [
                "mensagem" => "Favor Registrar a Meta 2,5 com 3 Digitos!",
            ];
        }
    } else {
        $erros = [
            "mensagem" =>
                "O ANO-MES para Cadastrar a Meta não Foi Preenchido Corretamente!",
        ];
    }
}

//Pegar o cadastro para editar
$dadosCadastro = null;
$testeget = $_GET["update"];


$idCadastro = (int) $_GET["update"];
if (!empty($idCadastro)) {
   
   
    
    $ano = substr($_POST["mes_ano"], -7, 4);
    $mes = substr($_POST["mes_ano"], -2, 2);
    $operacao = $_POST["operacao"];
    $supervisor = $_POST["supervisor"];
    $dadosCadastro = model_operacional::getMeta($idCadastro);
     
    

    $mes_referencia = $dadosCadastro[0]["mes_ano"];
    $dadosCadastro[0]["ano"] = substr($mes_referencia, 0, 4);
    $dadosCadastro[0]["mes"] = substr($mes_referencia, 5, 2);
}

if (
    $_SESSION["user"]->cargo == 4 ||
    $_SESSION["user"]->cargo == 2 ||
    $_SESSION["user"]->cargo == 3
) {
    loadTemplateView("cadastrar_metas", [
        "metaCadastrada" => $metaCadastrada,
        "erros" => $erros,
        "relacaoOperacoes" => $relacaoOperacoes,
        "relacaoSupervisores" => $relacaoSupervisores,
        "relacaoUnidades" => $relacaoUnidades,
        "dadosCadastro" => $dadosCadastro[0],
    ]);
} else {
    loadTemplateView("tela_inicial");
}
