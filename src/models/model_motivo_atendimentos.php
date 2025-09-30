<?php
// model para pegar os possiveis motivos atendimentos

class model_motivo_atendimentos extends Model {
    protected static $tableName = "teste_dados";
        protected static $columns = [
            "id",
            "motivo_atendimento"
        ];


    
    public static function pegarDadosMotivosCancelamentos(){
       
        $registry = self::getOneCelescMotivosAtendimentos();
        if(!$registry){
            $registry = new model_motivo_atendimentos([
    
                'id'=> 0, 
                'motivo_atendimento'=> 0
                
            ]);
            
        }
    
        
        return $registry;
        
    }

    
    public static function pegarQualquerCoisa($userId){
        
    
        
        return 1;
        
    }
        



}





?>