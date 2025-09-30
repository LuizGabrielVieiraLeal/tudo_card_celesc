<?php
class ModelOperacao {
    private static $table = 'operacoes';

    public static function listar() {
        return Database::list(self::$table);
    }
}
?>