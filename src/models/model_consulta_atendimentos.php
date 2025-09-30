<?php 
// model para pegar os atendimentos sac e cancelamentos

class model_consulta_atendimentos extends Model {
    protected static $tableName = "teste_dados";
        protected static $columns = [
            "id",
            "id_cliente",
            "motivo_atendimento",
            "telefone_contato_recebido",
            "nome_contato_recebido",
            "user_responsavel",
            "motivo_cancelamento",
            "descricao_atendimento",
            "data_hora_atendimento"
        ];


    
    public static function pegarDadosAtendimentos($id_cliente){
        $registry = self::getOneCelescAtendimentos($id_cliente);
        if(!$registry){
            $registry = new model_consulta_atendimentos([
    
                'id'=> $id_cliente, 
                'id_cancelamento'=> 0, 
                'id_cliente'=> 0,
                'motivo_atendimento'=> 'sem informacao',
                'telefone_contato_recebido'=> 0,
                'nome_contato_recebido'=> 0,
                'user_responsavel'=> 0,
                'motivo_cancelamento'=> 0,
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