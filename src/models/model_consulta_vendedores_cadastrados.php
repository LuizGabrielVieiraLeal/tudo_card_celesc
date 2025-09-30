
<?php

class model_consulta_vendedores_cadastrados extends Model {
    protected static $tableName = "teste_dados";
        protected static $columns = [
            "id",
            "cpf",
            "nome_vendedor",
            "situacao",
            "operacao",
            "equipe",
            "user_cadastrou",
            "data_hora_cadastro"
            
            
        ];


    
    public static function VendedorCadastrado($cpf){
        $registry = self::getCelescVendedorCadastrado($cpf);
        if(!$registry){
            $registry = new model_consulta_vendedores_cadastrados([
                "id"=> 0,
                "cpf"=> 0,
                "nome_vendedor"=> 0,
                'situacao'=> 0, 
                'operacao'=> 'sem informação',
                'equipe'=> 0,
                'user_cadastrou'=> 0,
                'data_hora_cadastro'=> 0
            ]);
            
        }
    
        
        return $registry;
       
        
    }

    
    public static function pegarQualquerCoisa($userId){
        
    
        
        return 1;
        
    }
        



}






?>  