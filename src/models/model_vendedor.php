<?php
class ModelVendedor {
    protected static $table = 'vendedores';

    public static function create($dados): bool {
        return Database::create(self::$table, $dados);
    }

    public static function update($id, $table): bool {
        return Database::update(self::$table, $id, $dados);
    }

    public static function findById($id) {
        return Database::findById(self::$table, $id);
    }

    public static function findByCPF($cpf) {
        return Database::findByField(self::$table, 'cpf', $cpf);
    }

    public static function contar($where) {
        return Database::count(self::$table, $where);
    }

    public static function listarNaoCadastrados($porPagina, $offset) {
        $sql = "SELECT 
                i.operador AS vendedor_cadastrar
                FROM wwagen_celesc_faturamento.clientes a
                JOIN wwagen_integracao_ibridge.integracao_vendas_ibridge i
                    ON i.codigo = a.cpf COLLATE utf8_unicode_ci
                LEFT JOIN wwagen_celesc_faturamento.vendedores v
                    ON v.nome_vendedor = i.operador COLLATE utf8_unicode_ci
                WHERE a.id_vendedor IS NULL
                AND v.id IS NULL -- significa que o nome do operador não está cadastrado como vendedor
                GROUP BY i.operador
                LIMIT $porPagina OFFSET $offset";

        $resultado = Database::execute($sql);
        return ($resultado instanceof mysqli_result) ? $resultado->fetch_all(MYSQLI_ASSOC) : null;
    }
}