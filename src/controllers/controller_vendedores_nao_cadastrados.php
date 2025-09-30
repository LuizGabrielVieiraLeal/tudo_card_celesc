<?php
session_start();
requireValidSession();// validando sessao

$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$porPagina = 10;
$offset = ($pagina - 1) * $porPagina;

 // pegar lista de vendedores não cadastrados
$vendedores_cadastrar = ModelVendedor::listarNaoCadastrados($porPagina, $offset);

$totalRegistros = count($vendedores_cadastrar);
$totalPaginas = ceil($totalRegistros / $porPagina);

if($_SESSION['user']->cargo != 6 or $_SESSION['user']->cargo !=5 ){
    loadTemplateView('relacao_vendedores_cadastrar',[
        'vendedores_cadastrar'=>$vendedores_cadastrar,
        'paginaAtual'=>$pagina,
        'totalPaginas'=>$totalPaginas
    ]);
}else{
    loadTemplateView('tela_inicial');
}
?>