<?php 
// model para fazer a insert de clientes não perturbe

class model_insert_feriados extends Model {
    protected static $tableName = "teste_dados";
        protected static $columns = [
            "data_cad_feriado",
            "descricao",
            "id_responsavel_atendimento"
            
        ];


    
    public static function InsertCadastroFeriadoClienteCelesc($dados){
        $registry = self::insertCadastroFeriadoCelesc($dados);
        if(!$registry){
            $registry = new model_insert_feriados([
    
                'data_cad_feriado'=> 0, 
                'descricao'=> 'sem informacao',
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