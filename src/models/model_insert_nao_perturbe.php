<?php 
// model para fazer a insert de clientes não perturbe

class model_insert_nao_perturbe extends Model {
    protected static $tableName = "teste_dados";
        protected static $columns = [
            "cpf",
            "nome_cliente",
            "telefone_contato",
            "responsavel_contato",
            "descricao",
            "id_responsavel_cadastro"
            
        ];


    
    public static function InsertNaoPerturbeClienteCelesc($dados){
        $registry = self::insertNaoPerturbeCelesc($dados);
        if(!$registry){
            $registry = new model_insert_nao_perturbe([
    
                'cpf'=> 0, 
                'nome_cliente'=> 'sem informacao',
                'telefone_contato'=> 0,
                'responsavel_contato'=> 0,
                'descricao'=> 0,
                'id_responsavel_cadastro'=> 0
               
            ]);
            
        }
    
        
        return $registry;
        
    }

    
    public static function pegarQualquerCoisa($userId){
        
    
        
        return 1;
        
    }
        



}








?>