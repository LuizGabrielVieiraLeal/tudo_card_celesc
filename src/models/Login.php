<?php 




class Login extends Model {

    public function validate(){
        $errors = [];
        if(!$this->login_user){
            $errors['login_user'] = 'Login é um campo obrigatorio';
        }
        
        if(!$this->password){
            $errors['password'] = 'Por favor, informe a senha';
        }

        if(count($errors) > 0 ){
            throw new ValidationException($errors);

        }
           


    }



    // acossiação com a tela login front - login e senha
    public function checkLogin(){
         $this->validate();
        $user = User::getOne(['login_user' => $this->login_user]);
       if($user){

        if($user-> end_date){
            throw new AppException('Usuario Não esta Ativo !');    
        }

           // $this->password-- senha digitada pelo user e $user->password o retorno de senha capturada no banco com o email
           
           if(password_verify($this-> password, $user->password)){
               return $user;
            }
        }
        throw new AppException('Usuario e Senha estão invalidos ');

    }
    

}






?>