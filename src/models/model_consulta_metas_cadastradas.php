<?php

class model_consulta_metas_cadastradas extends Model {
    protected static $tableName = "teste_dados";
        protected static $columns = [
            "id",
            "mes_referencia",
            "meta_25",
            "meta_30",
            "meta_37",
            "dias_uteis",
            "feriados"
            
        ];


    
    public static function MetasCadastradas($ano=2016,$mes=1){
        $registry = self::getCelescMetasCadastradas($ano,$mes);
        if(!$registry){
            $registry = new model_consulta_metas_cadastradas([
                "id"=> 0,
                'mes_referencia'=> 0, 
                'meta_25'=> 0,
                'meta_30'=> 'sem informacao',
                'meta_37'=> 0,
                'dias_uteis'=> 0,
                'feriados'=> 0
            ]);
            
        }
    
        
        return $registry;
        
    }

    
    public static function pegarQualquerCoisa($userId){
        
    
        
        return 1;
        
    }
        



}






?>  