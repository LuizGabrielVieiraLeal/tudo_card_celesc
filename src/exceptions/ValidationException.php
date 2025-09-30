<?php 

class ValidationException extends AppException {
    public function __construct(
        $errors = [],
        $message = 'Erros de validação',
        $code = 0, 
        $previous = null){
        parent:: __construct($message,$code, $previousl);
        $this->errors = $errors;
    }

    public function getErrors(){ // retorna os erros
        return $this->errors;
    }

    public function get($att){// pega um erro especifico 
        return $this->errors[$att];

    }

}


?>