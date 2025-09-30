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
    $contOperacoes = 0;

    ?>
    <link rel="stylesheet" href="assets/css/menu.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.11/jquery.mask.min.js"></script>

</head>

<main lang="pt-BR" class="content">
    <div class="content-title mb-4">
        <i class="icon icofont-users-social mr-2" style= "color: #5bb398;"></i>
        <div>
            <h1><?= isset($modelId) ? "Atualizar" : "Criar";?> Equipe</h1>
            <h2>Sistema de Criação e Edição de Equipe do CRM</h2>
        </div>
    </div>
    <div class="card">
        <div class = "card-header">
            <h3><?php
                if(isset($modelId)){
                    echo("Dados da Equipe:");
                }else{
                    echo("Cadastro da Equipe:");
                }

                ?></h3>

        </div>

        <form action="#" method="post" id="post_cadastrar_vendedores">
            <div class ="div_pesquisa ">
                <div class = "dados_pesquisa content-title">
                    <tr class ="tr_forma">
                        <td>
                            <label class = "form-label"for="supervisor">Nome Equipe:</label>
                            <input class = " input-name mr-2" value = "<?=$model['supervisor'] ?? '' ?>"
                                   name="supervisor" id="supervisor" type="text" required>
                        </td>
                    </tr>
                    <input type="hidden" id="consulta"name = "consulta" >
                </div>
            </div>
        </form>

    </div>

    <div class = "mensagens_erros">
        <?php include(TEMPLATE_PATH . '/alert_message.php' ) ?>
    </div>

    <div class = "card-footer d-flex justify-content-center">
        <button class ="btn btn-success btn-lg  mr-2" id="botao_cadastrar" name="botao_<?=isset($modelId) ? 'atualizar' : 'cadastrar'?>" type="submit" form="post_cadastrar_vendedores"
                value="Submit"><?= isset($modelId) ? "Atualizar" : "Cadastrar";?></button>
        <script>
            document.getElementById("botao_cadastrar").onclick = function() {myFunction3()};
            function myFunction3() {
                document.getElementById('consulta').value = <?= isset($modelId) ? "atualizar_user" : "cadastrar_user";?>;
            }
        </script>

    </div>
</main>

