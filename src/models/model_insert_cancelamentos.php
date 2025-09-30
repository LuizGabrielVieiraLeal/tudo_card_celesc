<?php 
// model para fazer a insert de clientes cancelados

class model_insert_cancelamentos extends Model {
    protected static $tableName = "teste_dados";
        protected static $columns = [
            "id_cliente",
            "id_motivo_cancelamento",
            "telefone_contato",
            "responsavel_contato",
            "descricao",
            "id_responsavel_cancelamento"
        ];


    
    public static function InsertCancelamentoClienteCelesc($dados){
        $registry = self::insertCancelamentoCelesc($dados);
        if(!$registry){
            $registry = new model_insert_cancelamentos([
    
                'id_cliente'=> 0, 
                'id_motivo_cancelamento'=> 0,
                'telefone_contato'=> 'sem informacao',
                'responsavel_contato'=> 0,
                'descricao'=> 0,
                'id_responsavel_cancelamento'=> 0
            ]);
            
        }
    
        
        return $registry;
        
    }

    public static function checkCancellation($id_cliente){
        
        $cancelado =  self::getcCheckCancellation($id_cliente);
        return $cancelado;
    }

    
    public static function pegarQualquerCoisa($userId){
        
    
        
        return 1;
        
    }
        



}








?>