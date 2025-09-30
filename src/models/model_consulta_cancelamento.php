<?php

class model_consulta_cancelamento extends Model {
    protected static $tableName = "cancelamentos";
        protected static $columns = [
            "id",
            "id_cliente",
            "id_motivo_cancelamento",
            "data_cancelamento"
            
        ];


    public static function pegarDadosCancelamentoCelesc($id_cliente){
        $registry = self::getOneCelesc(['id_cliente'=> $id_cliente]);
        if(!$registry){
            $registry = new model_consulta_cancelamento([
    
                'id'=> 0, 
                'id_cliente'=> $id_cliente,
                'id_motivo_cancelamento'=> 0,
                'data_cancelamento'=> 0
                
            ]);
            
        }
    
        
        return $registry;
        
    }
        



}






?>  