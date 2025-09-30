<?php

class model_cadastro_vndedores extends Model {
    protected static $tableName = "teste_dados";
        protected static $columns = [
            "id_cliente",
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


    
    public static function pegarDadosConsultaCpf($cpf){
        $registry = self::getOneCelescProcedure($cpf);
        if(!$registry){
            $registry = new model_cadastro_vndedores([
                "id_cliente"=> 0,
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