<?php 
// model para fazer a insert de clientes não perturbe

class model_insert_meta extends Model {
    protected static $tableName = "teste_dados";
        protected static $columns = [
            "ano_mes_cad_meta",
            "meta_2_5",
            "meta_3_0",
            "meta_3_7",
            "dias_uteis",
            "id_responsavel_atendimento"
            
        ];


    
    public static function InsertCadastroMetaClienteCelesc($dados){
        $registry = self::insertCadastroMetaCelesc($dados);
        if(!$registry){
            $registry = new model_insert_meta([
    
                'ano_mes_cad_meta'=> 0, 
                'meta_2_5'=> 'sem informacao',
                'meta_3_0'=> 0,
                'meta_3_7'=> 0,
                'dias_uteis'=> 0,
                'id_responsavel_atendimento'=> 0
               
            ]);
            
        }
    
        
        return $registry;
        
    }

    
    public static function pegarQualquerCoisa($userId){
        
    
        
        return 1;
        
    }
        



}








?>