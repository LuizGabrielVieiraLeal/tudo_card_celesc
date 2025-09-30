<head>
<?php

$atendimento = 0;

?>
<link rel="stylesheet" href="assets/css/menu.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.11/jquery.mask.min.js"></script>

</head>
<main lang="pt-BR" class="content">
    <div class="content-title mb-4">
        <i class="icon icofont-users-social mr-2" style= "color: #5bb398;"></i>
        <div>
            <h1>Gestão de Acessos Usuarios</h1>
            <h2>Sistema de Gestão dos Usuario do CRM</h2>
        </div>
    </div>
    <a class="btn btn-lg btn-primary m-3"
        href="controller_gestao_user_save.php"> Novo Usuário
    </a>
    <table class = "table table-bordared table-striped table-hover">
        <thead>
            <th>Nome</th>
            <th>Login</th>
            <th>Data Cadastro</th>
            <th>Data de Inativação</th>
            <th>Ações</th>
        </thead>
        <tbody>
            <?php foreach($users as $user):?>
                <tr>
                    <td><?=$user->name ?></td>
                    <td><?=$user->login_user ?></td>
                    <td><?=$user->start_date ?></td>
                    <td><?=$user->end_date ?></td>
                    <td>
                        <a href="controller_gestao_user_save.php?update=<?= $user->id ?>" class = "btn btn-warning rounded-circle mr-2">
                            <i class="icofont-edit"></i>
                        </a>
                         
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>

</main>