<style>
    .switch {
        position: relative;
        display: inline-block;
        width: 60px;
        height: 34px;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }
    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        -webkit-transition: .4s;
        transition: .4s;
    }
    .slider:before {
        position: absolute;
        content: "";
        height: 26px;
        width: 26px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        -webkit-transition: .4s;
        transition: .4s;
    }

    input:checked + .slider {
        background-color: #2196F3;
    }

    input:focus + .slider {
        box-shadow: 0 0 1px #2196F3;
    }

    input:checked + .slider:before {
        -webkit-transform: translateX(26px);
        -ms-transform: translateX(26px);
        transform: translateX(26px);
    }

    /* Rounded sliders */
    .slider.round {
        border-radius: 34px;
    }

    .slider.round:before {
        border-radius: 50%;
    }
</style>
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
            <h1>Gestão das Equipes</h1>
            <h2>Sistema das Equipes do CRM</h2>
        </div>
    </div>
    <a class="btn btn-lg btn-primary m-3"
       href="controller_gestao_team_save.php"> Nova Equipe
    </a>
    <div class="card">
            <div class = "mensagens_erros">
                <?php include(TEMPLATE_PATH . '/mensagens_erros.php' ) ?>
            </div>
        </form>
        <div class = "card-header">
            <h5>Relação das Equipes:</h5>
        </div>
        <table class = "table table-bordared table-striped table-hover">
            <thead>
            <th>Supervisor</th>
            <th style="text-align: center; vertical-align: middle;">Ações</th>
            </thead>
            <tbody>
            <?php foreach($equipes as $equipe):?>
                <tr>
                    <td><?=$equipe['supervisor'] ?></td>
                    <td style="text-align: center; vertical-align: middle;">
                        <a href="controller_gestao_team_save.php?update=<?=( $equipe['id']?? $equipe['Id']) ?>" class="btn btn-warning rounded-circle mr-2">
                            <i class="icofont-edit"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
</main>
<style>
    .pagination a { color: black; float: left; padding: 8px 16px; text-decoration: none; transition: background-color .3s; } .pagination a.active { background-color: dodgerblue; color: white; } .pagination a:hover:not(.active) { background-color: #ddd; }

</style>