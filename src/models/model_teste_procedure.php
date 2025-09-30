<?php 

class model_teste_procedure extends Model {
    protected static $tableName = "teste_dados";
        protected static $columns = [
            "cpf",
            "unidade_consumidora",
            "nome_cliente",
            "situacao",
            "data_venda",
            "data_cancelamento",
            "motivo_cancelamento",
            "vendedor",
            "responsavel_cancelamento"
        ];


    
    public static function pegarDadosAleatorios2($cpf){
        //$registry = self::getOne2(['id'=> $userId]);
        $registry = self::getOneCelescProcedure($cpf);
        if(!$registry){
            $registry = new model_teste_procedure([
    
                'cpf'=> $cpf, 
                'unidade_consumidora'=> 0,
                'nome_cliente'=> 'sem informacao',
                'situacao'=> 0,
                'data_venda'=> 0,
                'data_cancelamento'=> 0,
                'motivo_cancelamento'=> 0,
                'vendedor'=> 0,
                'responsavel_cancelamento'=> 0
            ]);
            
        }
    
        
        return $registry;
        
    }
    public static function pegarQualquerCoisa($userId){
        
    
        
        return 1;
        
    }
        



}








?>