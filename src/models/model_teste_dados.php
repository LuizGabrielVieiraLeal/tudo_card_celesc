<?php 

class model_teste_dados extends Model {
    protected static $tableName = "teste_dados";
        protected static $columns = [
            "id",
            "dado_aleatorio",
            "dado_aleatorio_2"
        ];


    public static function pegarDadosAleatorios($userId){
        $registry = self::getOne(['id'=> $userId]);
        if(!$registry){
            $registry = new model_teste_dados([
    
                'id'=> $userId, 
                'dado_aleatorio'=> 'sem informacao',
                'dado_aleatorio_2'=> 0
            ]);
            
        }
    
        
        return $registry;
        
    }
    public static function pegarDadosAleatorios2($userId){
        //$registry = self::getOne2(['id'=> $userId]);
        $registry = self::getOneCelesc(['id'=> $userId]);
        if(!$registry){
            $registry = new model_teste_dados([
    
                'id'=> $userId, 
                'dado_aleatorio'=> 'sem informacao',
                'dado_aleatorio_2'=> 0
            ]);
            
        }
    
        
        return $registry;
        
    }
    public static function pegarQualquerCoisa($userId){
        
    
        
        return 1;
        
    }
        



}








?>