<?php
class ModelCliente {
    private static $table = 'clientes';

    public static function findByCPF($cpf) {
        return Database::findByField(self::$table, 'cpf', $cpf);
    }
}
?>