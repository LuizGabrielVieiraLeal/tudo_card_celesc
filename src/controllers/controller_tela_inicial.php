<?php 
session_start();
requireValidSession();// validando sessao



// baixar vendas pendentes de auditoria
$Tot_vendas_pendentes_auditoria = model_tela_inicial::total_vendas_pendentes_tratamento_auditoria();

// baixar vendas pendentes na operação
$Tot_vendas_pendentes_supervisor = model_tela_inicial::total_vendas_pendentes_tratamento_supervisor();
// baixar vendas vendas de hoje

$Tot_vendas_hoje = model_tela_inicial::total_vendas_hoje();
// baixar vendas mes

$Tot_vendas_mes = model_tela_inicial::total_vendas_mes();

// baixar meta do mes

$Meta_3_7_mes = model_tela_inicial::meta_mes();
// baixar projeção da meta
$proj_meta_mes = model_tela_inicial::proj_meta_mes();







$dados = [
    "Tot_vendas_pendentes_auditoria" =>$Tot_vendas_pendentes_auditoria[0]['vendas_pendentes_auditoria'],
    "Tot_vendas_pendentes_supervisor" =>$Tot_vendas_pendentes_supervisor[0]['vendas_pendentes_supervisao'],
    "Tot_vendas_hoje" =>$Tot_vendas_hoje[0]['vendas_hoje'],
    "Tot_vendas_mes" =>$Tot_vendas_mes[0]['total_vendas_mes'],
    "meta_mes" =>$Meta_3_7_mes[0]['meta_mes'],
    "projecao_meta" =>number_format($proj_meta_mes[0]['projecao_meta'] , 2, '.', ''),
    "Tot_vendas_sem_gravacoes" =>$Vendas_sem_gravacoes[0]['Tot_vendas_sem_gravacoes'],
];






loadTemplateView('tela_inicial',["dados"=>$dados]);
   
  

?>