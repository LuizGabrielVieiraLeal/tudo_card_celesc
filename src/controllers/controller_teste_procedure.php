<?php 
session_start();
requireValidSession();// validando sessao

$id = 1;

$cpf = '93365721991';

$resultado = model_teste_procedure::pegarDadosAleatorios2($cpf);

print_r($resultado);

loadTemplateView('day_records');
   
  

?>