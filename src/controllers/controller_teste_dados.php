<?php

session_start();
requireValidSession();// validando sessao


loadModel('model_teste_dados');/// baixando o model de teste de dados

$id = 1;
$date = (new Datetime())->getTimestamp();
$today = strftime('%d de %B de %Y', $date);

$records = model_teste_dados::pegarDadosAleatorios($id);   // chamando metodo de loadfromUserAndDate



loadTemplateView('teste_dados',['today'=>$today,'records'=>$records]);// fazendo o load da pagina dayrecordes, 


?>