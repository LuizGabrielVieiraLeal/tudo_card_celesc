<?php
session_start();
requireValidSession(); // validando sessao

if ($_POST["campo_cpf"]) {
    $cpf = $_POST["campo_cpf"];
}
if ($_POST["unidade_consumidora"]) {
    $uc = $_POST["unidade_consumidora"];
}

if (strlen($cpf) == 11) {
    $consultaClienteCpf = model_consulta_cliente_celesc::pegarDadosConsultaCpf($cpf);
}



if (empty($consultaClienteCpf) && strlen($uc) >= 5 && strlen($uc) <= 10) {
    
    $consultaClienteCpf = model_consulta_cliente_celesc::pegarDadosConsultaUc(
        $uc
    );

    $consultaClienteCpf = Model::toArray($consultaClienteCpf)["values"];
}



// gerando a lista de registro de atedimentos sac e cancelamentos

if ($consultaClienteCpf['id_cliente'] >=1) {
    $id_cliente = $consultaClienteCpf['id_cliente'];
    $consultaAtendimentos = model_consulta_atendimentos::pegarDadosAtendimentos(
        $id_cliente
    );

    if ($consultaAtendimentos == 1) {
        $consultaAtendimentos = ["id_cliente" => 99999999999];
    }
}

loadTemplateView("consulta_cliente", [
    "consultaClienteCpf" => $consultaClienteCpf,
    "consultaAtendimentos" => $consultaAtendimentos,
]); 
