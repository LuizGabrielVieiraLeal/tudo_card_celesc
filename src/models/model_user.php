<?php
class ModelUser {
    protected static $instancia = 'wwagen_usuarios.users';
    public $id;
    public $name;
    public $cargo;
    public $operacao;
    public $isAdmin;


    public function __construct($id = null) {
        $this->id = (int) $id;
        $dados = $this->findById($this->id);
        $this->name = $dados['name'];
        $this->cargo = $dados['cargo'];
        $this->operacao = $dados['operacao'];
        $this->isAdmin = $dados['is_admin'];
    }

    /**
     * @throws Exception
     */
    public static function validate($dados): bool {
        if (
            isset($dados['login_user']) &&
            isset($dados['password']) &&
            isset($dados['name']) &&
            isset($dados['start_date']) &&
            isset($dados['cargo']) &&
            isset($dados['operacao'])
        ) {
            $resultado = Database::count(self::$instancia, "login_user = '" . $dados['login_user'] . "'");
            if((int) $resultado > 0) 
                return false;
            return true;
        }
        return false;
    }

    public static function create($dados): bool {
        return Database::create(self::$instancia, $dados);
    }

    public static function update($id, $dados): bool {
        return Database::update(self::$instancia, $id, $dados);
    }

    public static function findById($id) {
        return Database::findById(self::$instancia, $id);
    }

    public static function findByLoginUser($loginUser) {
        return Database::findByField(self::$instancia, 'login_user', $loginUser);
    }

    public static function atualizarSenha($id, $novaSenha) {
        return Database::updatePassword($id, $novaSenha);
    }
}