<?php 
// model para fazer a insert de clientes cancelados

class model_insert_registro_sac extends Model {
    protected static $tableName = "teste_dados";
        protected static $columns = [
            "id_cliente",
            "id_motivo_atendimento",
            "telefone_contato_recebido",
            "nome_contato_recebido",
            "id_user",
            "id_motivo_cancelamento",
            "descricao_atendimento",
            "data_hora_atendimento"
        ];


    
    public static function InsertSACClienteCelesc($dados){
        $registry = self::insertSACCelesc($dados);
        if(!$registry){
            $registry = new model_insert_registro_sac([
    
                'id_cliente'=> 0, 
                'id_motivo_atendimento'=> 0,
                'telefone_contato_recebido'=> 'sem informacao',
                'nome_contato_recebido'=> 0,
                'id_user'=> 0,
                'id_motivo_cancelamento'=> 0,
                'descricao_atendimento'=> 0,
                'data_hora_atendimento'=> 0
            ]);
            
        }
    
        
        return $registry;
        
    }

    
    public static function pegarQualquerCoisa($userId){
        
    
        
        return 1;
        
    }
        



}








?>