<?php

class model_cosulta_feriados_cadastrados extends Model {
    protected static $tableName = "teste_dados";
        protected static $columns = [
            "id",
            "mes_referencia",
            "data_evento",
            "descricao",
            "data_hora_registro",
            "user_responsavel"
            
            
        ];


    
    public static function FeriadosCadastrados($ano=2016,$mes=1){
        $registry = self::getCelescFeriadosCadastrados($ano,$mes);
        if(!$registry){
            $registry = new model_cosulta_feriados_cadastrados([
                "id"=> 0,
                "mes_referencia"=> 0,
                'data_evento'=> 0, 
                'descricao'=> 'sem informação',
                'data_hora_registro'=> 0,
                'user_responsavel'=> 0
            ]);
            
        }
    
        
        return $registry;
        
    }

    
    public static function pegarQualquerCoisa($userId){
        
    
        
        return 1;
        
    }
        



}






?>  