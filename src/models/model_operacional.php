<?php

class model_operacional extends Model
{
    public static function desfazer_cancelamento_Operacional($dados)
    {
        $registry = self::getOneDesfazerCancelamentoSupervisor($dados);

        if (!$registry) {
            $registry = new model_operacional([
                "id_cliente" => 0,
            ]);
        }

        return $registry;
    }

    public static function desfazer_cancelamento_contratos($dados)
    {
        $registry = self::getOneDesfazerCancelamentoContratos($dados);

        if (!$registry) {
            $registry = new model_operacional([
                "id_cliente" => 0,
            ]);
        }

        return $registry;
    }

    public static function cancelamentoDefinitivo($dados)
    {
        $registry = self::InsertCancelamentoDefinitivo($dados);

        if (!$registry) {
            $registry = new model_operacional([
                "id_cliente" => 0,
                "id_responsavel" => 0,
            ]);
        }

        return $registry;
    }

    // pega a relação de operações Enel
    public static function relacaoOperacoes()
    {
        $registry = self::getOnerelacaoOperacoes();

        if (!$registry) {
            $registry = new model_operacional([
                "id" => 0,
                "nome_operacao" => 0,
            ]);
        }

        return $registry;
    }

    // pega a relação de supervisores Enel
    public static function relacaoSupervisores()
    {
        $registry = self::getOneRelacaoSupervisores();

        if (!$registry) {
            $registry = new model_operacional([
                "id" => 0,
                "nome_supervisor" => 0,
            ]);
        }

        return $registry;
    }

    public static function relacaoUnidades()
    {
        $registry = self::getOneRelacaoUnidades();

        if (!$registry) {
            $registry = new model_operacional([
                "id" => 0,
                "unidade" => 0,
            ]);
        }

        return $registry;
    }

    public static function updateCadastroMetaEnelEquipes($dados, $id)
    {
        $registry = self::updateCadastroMetaEnel($dados, $id);

        if (!$registry && gettype($registry) != "integer") {
            $registry = new model_insert_meta([
                "ano_mes_cad_meta" => 0,
                "supervisor" => 0,
                "operacao" => 0,
                "meta_2_5" => "sem informacao",
                "meta_3_0" => 0,
                "meta_3_7" => 0,
                "dias_uteis" => 0,
                "id_responsavel_atendimento" => 0,
            ]);
        }
        return $registry;
    }

    public static function getMeta($id){
        $registry = self::getCelescGetMetasCadastradas($id);
        if (!$registry) {
            $registry = new model_consulta_metas_cadastradas([
                "id" => 0,
                "supervisor" => 0,
                "operacao" => 0,
                "mes_referencia" => 0,
                "meta_25" => 0,
                "meta_30" => "sem informacao",
                "meta_37" => 0,
                "dias_uteis" => 0,
                "feriados" => 0,
            ]);
        }

        return $registry;
    }

    public static function metasCadastradas($ano, $mes, $operacao, $supervisor)
    {
        $registry = self::getCelescMetasCadastradas(
            $ano,
            $mes,
            $operacao,
            $supervisor
        );
        if (!$registry) {
            $registry = new model_consulta_metas_cadastradas([
                "id" => 0,
                "supervisor" => 0,
                "operacao" => 0,
                "mes_referencia" => 0,
                "meta_25" => 0,
                "meta_30" => "sem informacao",
                "meta_37" => 0,
                "dias_uteis" => 0,
                "feriados" => 0,
            ]);
        }

        return $registry;
    }

    public static function insertCadastroMetaEnelEquipes($dados)
    {
        $registry = self::insertCadastroMetaEnel($dados);
        if (!$registry) {
            $registry = new model_insert_meta([
                "ano_mes_cad_meta" => 0,
                "supervisor" => 0,
                "operacao" => 0,
                "meta_2_5" => "sem informacao",
                "meta_3_0" => 0,
                "meta_3_7" => 0,
                "dias_uteis" => 0,
                "id_responsavel_atendimento" => 0,
            ]);
        }

        return $registry;
    }

    public static function equipesEnel()
    {
        $registry = self::getOneEquipesEnel();
        if (!$registry) {
            $registry = new model_opracional([
                "id" => 0,
                "supervisor" => 0,
            ]);
        }

        return $registry;
    }

    public static function operacoesEnel()
    {
        $registry = self::getOneOperacoesEnel();
        if (!$registry) {
            $registry = new model_opracional([
                "id" => 0,
                "operacao" => 0,
            ]);
        }

        return $registry;
    }
}
