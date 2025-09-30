<?php 
// model para pegar os atendimentos sac e cancelamentos

class model_motivos_cancelamentos extends Model {
    protected static $tableName = "teste_dados";
        protected static $columns = [
            "id",
            "motivo_cancelamento"
        ];


    
    public static function pegarDadosMotivosCancelamentos(){
        $registry = self::getOneCelescMotivosCancelamentos();
        if(!$registry){
            $registry = new model_motivos_cancelamentos([
    
                'id'=> 0, 
                'motivo_cancelamento'=> 0
                
            ]);
            
        }
    
        
        return $registry;
        
    }

    
    public static function pegarQualquerCoisa($userId){
        
    
        
        return 1;
        
    }
        



}








?>