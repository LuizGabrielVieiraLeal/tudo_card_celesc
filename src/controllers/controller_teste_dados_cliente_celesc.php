<?php

session_start();
requireValidSession();// validando sessao


loadModel('model_consulta_cliente_celesc');/// baixando o model de teste de dados

$id = 51952;


$records = model_consulta_cancelamento::pegarDadosCancelamentoCelesc($id);   // chamando metodo de loadfromUserAndDate

print_r($records);

loadTemplateView('teste_dados');// fazendo o load da pagina dayrecordes, 


?>