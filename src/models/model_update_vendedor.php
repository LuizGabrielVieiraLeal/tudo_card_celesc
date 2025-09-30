<?php 
// model para fazer a insert de clientes não perturbe

class model_update_vendedor extends Model {
    protected static $tableName = "teste_dados";
        protected static $columns = [
            "id",
            "cpf",
            "situacao",
            "operacao",
            "equipe",
            "responsavel_edicao"
            
        ];


    
    public static function UpdateCadastroVendedorCelesc($dadosAlterar){
        $registry = self::UpdateCadastroVendedorCelescm($dadosAlterar);
       
        
        if(!$registry && $registry !=0){
            $registry = new model_update_vendedor([
    
                'id'=> 0, 
                'cpf'=> 'sem informacao',
                'situacao'=> 0,
                'operacao'=> 0,
                'equipe'=> 0,
                'responsavel_edicao'=> 0
               
            ]);
            
        }
    
        
        return $registry;
    
        
    }
    public static function CadastroVendedorCelesc($dados){
        $registry = self::InsertCadastroVendedorCelesc($dados);
        
        if(!$registry && $registry !=0){
            $registry = new model_update_vendedor([
    
                'id'=> 0, 
                'cpf'=> 'sem informacao',
                'situacao'=> 0,
                'operacao'=> 0,
                'equipe'=> 0,
                'responsavel_edicao'=> 0
               
            ]);
            
        }
    
        
        return $registry;
        
    }

    
    public static function pegarQualquerCoisa($userId){
        
    
        
        return 1;
        
    }
        



}








?>