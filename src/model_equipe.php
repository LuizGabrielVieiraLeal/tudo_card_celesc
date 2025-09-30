<?php
class ModelEquipe {
    protected static $instancia = 'wwcrmr_redeassist_celesc.equipes';

    public static function listar() {
        return Database::list(self::$instancia);
    }

    public static function relacaoDeVendasPendentesAprovacao($supervisor, $motivo_cancelamento, $limit = 10, $offset = 0) {
        $sql = "SELECT 
            a.id AS id_cliente,
            a.nome,
            a.cpf,
            a.data_venda,
            e.supervisor AS supervisor,
            mc.motivo_cancelamento
        FROM wwcrmr_redeassist_celesc.clientes a
        LEFT JOIN wwcrmr_redeassist_celesc.vendedores v ON v.id = a.id_vendedor
        LEFT JOIN wwcrmr_redeassist_celesc.equipes e ON e.id = v.equipe
        LEFT JOIN wwcrmr_redeassist_celesc.cancelamentos c ON c.id_cliente = a.id
        LEFT JOIN wwcrmr_redeassist_celesc.motivos_cancelamento mc ON mc.id = c.id_motivo_cancelamento
        LEFT JOIN wwcrmr_redeassist_celesc.cancelamento_definitivo cd ON cd.id_cliente = a.id
        WHERE 
            c.id IS NOT NULL
            AND cd.id IS NULL
            AND e.id = {$supervisor}
            AND c.id_motivo_cancelamento = {$motivo_cancelamento}
            AND a.data_venda >= '2025-01-01'
        ORDER BY a.data_venda DESC
        LIMIT {$limit} OFFSET {$offset}";
    
        $result = Database::execute($sql);
    
        $dados = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $dados[] = $row;
        }
    
        return $dados;
    }
    
    public static function totalVendasPendentesAprovacao($supervisor, $motivo_cancelamento) {
        $sql = "SELECT COUNT(*) AS total
        FROM wwcrmr_redeassist_celesc.clientes a
        LEFT JOIN wwcrmr_redeassist_celesc.vendedores v ON v.id = a.id_vendedor
        LEFT JOIN wwcrmr_redeassist_celesc.equipes e ON e.id = v.equipe
        LEFT JOIN wwcrmr_redeassist_celesc.cancelamentos c ON c.id_cliente = a.id
        LEFT JOIN wwcrmr_redeassist_celesc.cancelamento_definitivo cd ON cd.id_cliente = a.id
        WHERE 
            c.id IS NOT NULL
            AND cd.id IS NULL
            AND e.id = {$supervisor}
            AND c.id_motivo_cancelamento = {$motivo_cancelamento}
            AND a.data_venda >= '2025-01-01'";
    
        $result = Database::execute($sql);
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    }  
    
    public static function totalVendasPendentesAuditoria() {
        $sql = "SELECT 
            COUNT(c.id) AS total
        FROM 
            wwcrmr_redeassist_celesc.clientes c
        LEFT JOIN 
            wwcrmr_redeassist_celesc.cancelamentos ca 
            ON ca.id_cliente = c.id
        LEFT JOIN 
            wwcrmr_redeassist_celesc.cancelamento_definitivo cd 
            ON cd.id_cliente = c.id
        WHERE 
            ca.id IS NULL
            AND cd.id IS NULL
            AND c.data_venda >= '2025-01-01';
        ";
        $result = Database::execute($sql);
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    }

    public static function relacaoDeVendasPendentesAprovacaoMonitoria($limit = 10, $offset = 0) {
        $sql = "
                SELECT 
                    a.id AS id_cliente,
                    a.nome AS nome,
                    a.cpf AS cpf,
                    a.data_venda AS data_venda,
                    e.supervisor AS supervisor,
                    c.id AS cancelamento_id
                FROM 
                    wwcrmr_redeassist_celesc.clientes a
                LEFT JOIN wwcrmr_redeassist_celesc.vendedores v ON v.id = a.id_vendedor
                LEFT JOIN wwcrmr_redeassist_celesc.equipes e ON e.id = v.equipe
                LEFT JOIN wwcrmr_redeassist_celesc.cancelamentos c ON c.id_cliente = a.id
                LEFT JOIN wwcrmr_redeassist_celesc.cancelamento_definitivo cd ON cd.id_cliente = a.id
                WHERE 
                    c.id IS NULL
                    AND cd.id IS NULL
                    AND a.data_venda >= '2025-01-01'
                    AND NOT EXISTS (
                        SELECT 1 
                        FROM wwcrmr_redeassist_celesc.vendas_aprovadas_para_envio_gravacoes va
                        WHERE va.id_cliente = a.id
                    )
                ORDER BY 
                    a.data_venda DESC
                LIMIT {$limit} OFFSET {$offset}";


    
        $result = Database::execute($sql);
    
        $dados = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $dados[] = $row;
        }
    
        return $dados;
    }

    public static function totalVendasPendentesMonitoria() {
        $sql = "SELECT COUNT(*) AS total
            FROM wwcrmr_redeassist_celesc.clientes a
            LEFT JOIN wwcrmr_redeassist_celesc.vendedores v ON v.id = a.id_vendedor
            LEFT JOIN wwcrmr_redeassist_celesc.equipes e ON e.id = v.equipe
            LEFT JOIN wwcrmr_redeassist_celesc.cancelamentos c ON c.id_cliente = a.id
            LEFT JOIN wwcrmr_redeassist_celesc.cancelamento_definitivo cd ON cd.id_cliente = a.id
            WHERE 
                c.id IS NULL
                AND cd.id IS NULL
                AND a.data_venda >= '2025-01-01'";
        
        $result = Database::execute($sql);
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    }
}