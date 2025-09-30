<?php


class User extends Model {
      protected static $tableName = "users";
    protected static $columns = [
        "id",
        "name",
        "password",
        "email",
        "login_user",
        "start_date",
        "end_date",
        "is_admin",
        "cargo",
        "operacao",
        "setor"
    ];

    public function insert(){
        $this->is_admin = $this->is_admin ? 1 : 0;
        if(!$this->end_date) $this->end_date = null;
        return parant::insert();
    }
}  