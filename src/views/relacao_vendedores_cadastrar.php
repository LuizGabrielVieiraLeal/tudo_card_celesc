<head>
<?php
$atendimento = 0;
$atendimento2 = 0;
$atendimento3 = 0;

// Aqui você teria sua lógica de SQL com LIMIT e OFFSET
// $vendedores_cadastrar = getVendedoresNaoCadastrados($offset, $porPagina);
// $totalPaginas = calculaTotalPaginas(); // Você deve calcular isso com base no total

?>
<link rel="stylesheet" href="assets/css/menu.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.11/jquery.mask.min.js"></script>
</head>

<main lang="pt-BR" class="content">
    <div class="content-title mb-4">
        <i class="icon icofont-fix-tools mr-2" style="color: #5bb398;"></i>
        <div>
            <h1>Gestão de Vendedores Não Cadastrados</h1>
            <h2>Sistema de Gestão dos Colaboradores com Vendas e sem Cadastro no CRM</h2>
        </div>
    </div>
    <div class="card">
        <form action="#" method="post" id="post_cosulta_cliente">
            <div class="card-header">
                <h3>Vendedores não Cadastrados:</h3>
            </div>
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <th>Nome Vendedor</th>
                    <th>Cadastrar Vendedor:</th>
                </thead>
                <tbody>
                    <?php foreach($vendedores_cadastrar as $vendedores): ?>
                        <?php if ($vendedores['vendedor_cadastrar'] != null): ?>
                            <tr>
                                <td style="width: 85%;"><?= $vendedores['vendedor_cadastrar'] ?></td>
                                <td style="text-align: center">
                                    <a href="controller_cadastro_vendedores.php?update=<?= urlencode($vendedores['vendedor_cadastrar']) ?>" class="botao_aparecer btn btn-success rounded-circle mr-2">
                                        <i class="icofont-check"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach ?>
                </tbody>
            </table>
        </form>

        <!-- Paginação -->
        <nav aria-label="Navegação de página" class="mt-3">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                    <li class="page-item <?= $i == $paginaAtual ? 'active' : '' ?>">
                        <a class="page-link" href="?pagina=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>

    </div>
</main>
