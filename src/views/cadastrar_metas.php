<head>
    <?php

    $atendimento = 0;
    $atendimento2 = 0;
    $contOperacoes = 0;
    $contOperacoes2 = 0;
    $contunidades = 0;
    
    
    $dadosteste = [
        "id" => $metaCadastrada[0]['id'],
        "meta_25" => $metaCadastrada[0]['meta_25'],
        "meta_30" => $metaCadastrada[0]['meta_30'],
        "meta_37" => $metaCadastrada[0]['meta_37'],
        "dias_uteis" => $metaCadastrada[0]['dias_uteis']
    ];

    ?>

    <link rel="stylesheet" href="assets/css/menu.css">
</head>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.11/jquery.mask.min.js"></script>


<main lang="pt-BR" class="content">
    <div class="content-title mb-4">
        <i class="icon icofont-rulers-alt mr-2" style="color: #5bb398;"></i>
        <div>
            <h1>Cadastrar as Metas Mensais</h1>
            <h2>Sistema para Cadastro e Cosulta de Metas Operacionais</h2>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h3>Preencha uma das formas de consulta:</h3>

        </div>

        <form action="#" method="post" id="form_cadastrar_metas">
            <div class="div_pesquisa ">
                <div class="dados_pesquisa content-title">
                    <tr class="tr_forma">
                        <td>

                            <label class="form-label" for="mes_ano"> Ano/Mês :</label>
                            <input class=" input mr-2" type=text id="mes_ano" name="mes_ano" placeholder="          aaaa-mm">
                            <script type="text/javascript">
                                $("#mes_ano").mask("0000-00");
                            </script>

                            <input type="hidden" id="cadastrar_meta" name="cadastrar_meta">
                            <input type="hidden" id="edit_cadastrar" name="edit_cadastrar">
                        </td>
                        <td class="td_form">
                            <label class="form-label" for="supervisor">Supervisor :</label>

                            <select class="mr-2" name="supervisor" id="supervisor">
                                <?php
                                while((count($relacaoSupervisores)-1)>$atendimento){
                                    echo "<option value=\"" . $relacaoSupervisores[$atendimento]['id'] . "\">" .  $relacaoSupervisores[$atendimento]['nome_supervisor'] . "</option>";
                                    $atendimento++;
                                }
                                ?>

                            </select>
                        </td>

                        <td class="td_form">
                            <label class="form-label" for="operacao">Operações :</label>

                            <select class="mr-5" name="operacao" id="operacao">
                                <?php
                                while((count($relacaoOperacoes)-1)>$contOperacoes){
                                    echo "<option value=\"" . $relacaoOperacoes[$contOperacoes]['id'] . "\">" .  $relacaoOperacoes[$contOperacoes]['nome_operacao'] . "</option>";
                                    $contOperacoes++;
                                }
                                ?>

                            </select>
                        


                        <td>
                            <button class="btn btn-success btn-lg icofont-spinner-alt-5 ml-1 " id="botao_consulta" name="botao_consulta" type="submit" form="form_cadastrar_metas" value="Submit"> Consultar</button>

                            <script>
                                document.getElementById("botao_consulta").onclick = function() {
                                    myFunction()
                                };

                                function myFunction() {
                                    document.getElementById('cadastrar_meta').value = 'consultaa';

                                }
                            </script>

                        </td>


                    </tr>
                </div>

            </div>

            <div class="config_tabelas">
                <table class="tabelas">
                    <thead>
                    <tr>
                        <th colspan="9">Meta Cadastrada</th>
                    </tr>
                    </thead>
                    <colgroup span="2"></colgroup>
                    <tr>
                        <th>Supervsor</th>
                        <th>Operação</th>
                        <th>Mês Referencia</th>
                        <th>Meta 2,5 Operador</th>
                        <th>Meta 3,0 Operador</th>
                        <th>Meta 3,7 Operador</th>
                        <th>Dias Uteis</th>
                        <th>Feriados</th>
                        <th>Ação</th>
                    </tr>
                    <tr>
                        <td><?=$metaCadastrada[0]['supervisor'] ?? '--'?></td>
                        <td><?=$metaCadastrada[0]['operacao'] ?? '--'?></td>
                        <td><?=substr($metaCadastrada[0]['mes_referencia'], 0, -3) ?? '--'?></td>
                        <td><?=$metaCadastrada[0]['meta_25'] ?? '--'?></td>
                        <td><?=$metaCadastrada[0]['meta_30'] ?? '--'?> </td>
                        <td><?=$metaCadastrada[0]['meta_37'] ?? '--'?> </td>
                        <td><?=$metaCadastrada[0]['dias_uteis'] ?? '--'?> </td>
                        <td><?=$metaCadastrada[0]['feriados'] ?? '--'?> </td>
                        <td>

                            <?php if(isset($metaCadastrada) && isset($metaCadastrada[0]['id'])): ?>
                                <a href="/controller_cadastrar_metas.php?update=<?php echo($metaCadastrada[0]['id']);?>" class="botao_aparecer btn btn-primary rounded-circle mr-2">
                                    <i class="icofont-edit"></i>
                                </a>
                                <script>
                                    document.getElementById("edit_cadastrar_meta").onclick = function() {
                                        myFunction12()
                                    };
                                    s

                                    function myFunction12() {
                                        document.getElementById('edit_cadastrar').value = 'edit_cadastrar_meta';

                                    }
                                </script>
                            <?php endif; ?>

                        </td>
                    </tr>

                </table>

            </div>

            <div class="card-header">
                <h5>Cadastro de Meta:</h5>

            </div>
            <div class="mensagens_erros">
                <?php include(TEMPLATE_PATH . '/mensagens_erros.php' ) ?>
            </div>
            <div class="div_pesquisa ">
                <div class="dados_pesquisa content-title">

                    <?php if(isset($dadosCadastro)): ?>
                        <input type="hidden" id="id_cadastro" value="<?= $dadosCadastro['id']; ?>" name="id_cadastro">
                    <?php endif; ?>
                    <tr class="tr_forma">
                        <td class="td_form">
                            <label class="form-label" for="ano_mes_cad_meta">Ano/Mês :</label>

                            <input class=" input mr-2" type=text id="ano_mes_cad_meta" name="ano_mes_cad_meta" value="<?= isset($dadosCadastro) ? $dadosCadastro['ano'].'-'.$dadosCadastro['mes'] : ''?>" <?= isset($dadosCadastro) ? 'disabled' : ''; ?> placeholder="          aaaa-mm">
                            <script type="text/javascript">
                                $("#ano_mes_cad_meta").mask("0000-00");
                            </script>
                        </td>
                        <td class="td_form">
                            <label class="form-label" for="supervisor_cad">Supervisor :</label>

                            <select class="mr-2" <?= isset($dadosCadastro) ? 'disabled' : ''; ?> name="supervisor_cad" id="supervisor_cad">
                                <?php while((count($relacaoSupervisores)-1)>$atendimento2): ?>
                                    <?php $su = $relacaoSupervisores[$atendimento2] ??''; ?>
                                    <option <?= isset($dadosCadastro) && $dadosCadastro['equipe'] == $su['id'] ? 'selected' : ''; ?> value="<?= $su['id'];?>"><?= $su['nome_supervisor'];?></option>
                                    <?php $atendimento2++; ?>
                                <?php endwhile; ?>
                            </select>
                        </td>

                        <td class="td_form">
                            <label class="form-label" for="operacao_cad">Operação :</label>

                            <select class="mr-2" <?= isset($dadosCadastro) ? 'disabled' : ''; ?> name="operacao_cad" id="operacao_cad">
                                <?php while((count($relacaoOperacoes)-1)>$contOperacoes2): ?>
                                    <?php $op = $relacaoOperacoes[$contOperacoes2] ??''; ?>
                                    <option <?= isset($dadosCadastro) && $dadosCadastro['operacao'] == $op['id'] ? 'selected' : ''; ?> value="<?= $op['id'];?>"><?= $op['nome_operacao'];?></option>
                                    <?php $contOperacoes2++; ?>
                                <?php endwhile; ?>

                            </select>
                        </td>

                    </tr>
                </div>
                <div class="dados_pesquisa content-title">
                    <tr class="tr_forma">
                        <td class="td_form">
                            <label class="form-label" for="meta_2_5">Meta 2,5 :</label>

                            <input class=" input mr-2" type=text id="meta_2_5" value="<?= isset($dadosCadastro) ? $dadosCadastro['meta_25'] : ''; ?>" name="meta_2_5">
                            <script type="text/javascript">
                                $("#meta_2_5").mask("000");
                            </script>

                        </td>
                        <td class="td_form">
                            <label class="form-label" for="meta_3_0">Meta 3,0 :</label>
                            <script type="text/javascript">
                                $("#meta_3_0").mask("000");
                            </script>

                            <input class=" input mr-2" type=text id="meta_3_0" value="<?= isset($dadosCadastro) ? $dadosCadastro['meta_30'] : ''; ?>" name="meta_3_0">
                        </td>
                        <td class="td_form">
                            <label class="form-label" for="meta_3_7">Meta 3,7 :</label>
                            <script type="text/javascript">
                                $("#meta_3_7").mask("000");
                            </script>

                            <input class=" input mr-2" type=numero id="meta_3_7" value="<?= isset($dadosCadastro) ? $dadosCadastro['meta_37'] : ''; ?>" name="meta_3_7">
                        </td>
                        <td class="td_form">
                            <label class="form-label" for="dias_uteis">Dias Uteis :</label>
                            <script type="text/javascript">
                                $("#dias_uteis").mask("00");
                            </script>

                            <input class=" input mr-2" type=numero id="dias_uteis" value="<?= isset($dadosCadastro) ? $dadosCadastro['dias_uteis'] : ''; ?>" name="dias_uteis">
                        </td>

                    </tr>
                </div>
            </div>

        </form>

    </div>
    <div class="card-footer d-flex justify-content-center">

        <?php if(isset($dadosCadastro)): ?>
            <button class="btn btn-warning btn-lg icofont-rulers-alt mr2 " id="botao_editar_cadastrar_meta" name="botao_editar_cadastrar_meta" type="submit" form="form_cadastrar_metas" value="Submit"> Atualizar Cadastrar Meta</button>
            <script>
                document.getElementById("botao_editar_cadastrar_meta").onclick = function() {
                    myFunction2()
                };
                s

                function myFunction2() {
                    document.getElementById('cadastrar_meta').value = 'cadastrar_meta';
                    document.getElementById('edit_cadastrar').value = 'edit_cadastrar';

                }
            </script>
        <?php else: ?>
            <button class="btn btn-success btn-lg icofont-rulers-alt mr2 " id="botao_cadastrar_meta" name="botao_cadastrar_meta" type="submit" form="form_cadastrar_metas" value="Submit"> Cadastrar Meta</button>
            <script>
                document.getElementById("botao_cadastrar_meta").onclick = function() {
                    myFunction2()
                };
                s

                function myFunction2() {
                    document.getElementById('cadastrar_meta').value = 'cadastrar_meta';

                }
            </script>
        <?php endif; ?>



    </div>

</main>