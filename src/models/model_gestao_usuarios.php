<?php 
// model para pegar os atendimentos sac e cancelamentos

class model_gestao_usuarios extends Model {
    protected static $tableName = "teste_dados";
        protected static $columns = [
            "id",
            "operacao"
        ];


    
    public static function pegarDadosCargos(){
    
        $registry = self::getOneCargosUsuarios();
        if(!$registry){
            $registry = new model_gestao_usuarios([
    
                'id'=> 0, 
                'operacao'=> 0
                
            ]);
            
        }
    
        
        return $registry;
        
    }
    public static function pegarDadosOperacoes(){
        $registry = self::getOneOperacoes();
        if(!$registry){
            $registry = new model_gestao_usuarios([
    
                'id'=> 0, 
                'operacao'=> 0
                
            ]);
            
        }
    
        
        return $registry;
        
    }

    public static function UpdateUsuario($dadosUpdate){
        $registry = self::UpdateDadosUsuario($dadosUpdate);
        
    
        
        return $registry;
        
    }

    public static function InsertUsuario($dados_cadastro){
        $registry = self::InsertCadastroUsers($dados_cadastro);
        
    
        
        return $registry;
        
    }

    

            
    public static function updateSenhaUser($senhaCadastrar,$id){
        $registry = self::updateUserSenha($senhaCadastrar,$id);
        
    
        
        return $registry;
        
    }


}








?>