<?php

class model_consulta_cliente_celesc extends Model {
    protected static $tableName = "teste_dados";
        protected static $columns = [
            "id_cliente",
            "cpf",
            "unidade_consumidora",
            "nome_cliente",
            "situacao",
            "data_venda",
            "data_cancelamento",
            "motivo_cancelamento",
            "vendedor",
            "responsavel_cancelamento"
        ];


    //Desfazer cancelamento definitivo
    public static function desfazer_cancelamento_definitivo($id_cliente){
        $result = self::getOneDesfazerCancelamentoDefinitivoSupervisor($id_cliente);

        return $result;
    }

    public static function isClientCanceled($id_cliente) {
        $registry = self::getResultClientCanceledCelesc($id_cliente);
        return isset($registry);
    }
    public static function pegarDadosConsultaCpf($cpf){
        $sql = "SELECT 
                    c.id AS id_cliente,
                    c.cpf,
                    uc.unidade_consumidora,
                    c.nome AS nome_cliente,
                    c.data_nascimento AS data_nascimento,
                    CASE 
                        WHEN canc.id IS NOT NULL THEN 'Inativo' 
                        ELSE 'Ativo' 
                    END AS situacao,
                    c.data_venda,
                    canc.data_cancelamento,
                    mc.motivo_cancelamento,
                    v.nome_vendedor AS vendedor,
                    u.name AS responsavel_cancelamento,
                    e.cidade,
                    e.cep
                FROM wwagen_celesc_faturamento.clientes c
                LEFT JOIN wwagen_celesc_faturamento.contratos cl ON cl.id_cliente = c.id
                LEFT JOIN wwagen_celesc_faturamento.uc uc ON uc.id_cliente = c.id
                LEFT JOIN wwagen_celesc_faturamento.cancelamentos canc ON canc.id = cl.id_cancelamento
                LEFT JOIN wwagen_celesc_faturamento.motivos_cancelamento mc ON mc.id = canc.id_motivo_cancelamento
                LEFT JOIN wwagen_celesc_faturamento.vendedores v ON v.id = c.id_vendedor
                LEFT JOIN wwagen_usuarios.users u ON u.id = canc.id_responsavel_cancelamento
                LEFT JOIN wwagen_celesc_faturamento.enderecos e ON e.id = cl.id_endereco
                WHERE c.cpf = $cpf
                LIMIT 1;
                ";



        $result = Database::execute($sql);

        if ($result instanceof mysqli_result) {
            $row = $result->fetch_assoc();
            return $row;
        }

        return null;
    }

    public static function pegarDadosConsultaUc($uc){
        $registry = self::getOneCelescProcedureUC($uc);
        if(!$registry){
            $registry = new model_consulta_cliente_celesc([
    
                'cpf'=> 0, 
                'unidade_consumidora'=> $uc,
                'nome_cliente'=> 'sem informacao',
                'situacao'=> 0,
                'data_venda'=> 0,
                'data_cancelamento'=> 0,
                'motivo_cancelamento'=> 0,
                'vendedor'=> 0,
                'responsavel_cancelamento'=> 0
            ]);
            
        }
    
        
        return $registry;
        
    }
    public static function pegarQualquerCoisa($userId){
        
    
        
        return 1;
        
    }
        



}






?>  