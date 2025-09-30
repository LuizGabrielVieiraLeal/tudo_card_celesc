<?php
class ModelEquipe {
    private static $table = 'equipes';

    public static function listar() {
        return Database::list(self::$table);
    }

    public static function buscar($id) {
        return Database::findById(self::$table, $id);
    }

    public static function criar($dados) {
        return Database::create(self::$table, $dados);
    }

    public static function atualizar($id, $dados) {
        return Database::update(self::$table, $id, $dados);
    }

    public static function contar($where) {
        return Database::count(self::$table, $where);
    }
}
?>