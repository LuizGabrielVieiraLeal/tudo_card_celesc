<?php

class model_controle_faltas extends Model {
    protected static $tableName = "teste_dados";
        protected static $columns = [
            "cpf_vendedor",
            "nome_vendedor",
            "data_falta",
            "responsavel_cadastro",
            "tipo_ausencia",
            "descricao_ausencia",
            "data_hora_cadastro"
            
            
        ];


    
    public static function FaltasCadastradasCPF($cpf,$dias){
        $registry = self::getCelescFaltasCadastradasCpf($cpf,$dias);
        if(!$registry){
            
            $registry = new model_controle_faltas([
                "cpf_vendedor"=> 0,
                "nome_vendedor"=> 0,
                'data_falta'=> 0, 
                'responsavel_cadastro'=> 'sem informação',
                'tipo_ausencia'=> 0,
                'descricao_ausencia'=> 0,
                'data_hora_cadastro'=> 0
            ]);
            
        }
        
        return $registry;
        
    }

    public static function FaltasCadastradasNomeVendedor($nome_vendedor,$dias){
        var_dump('AQUI');exit;
        $registry = self::getCelescFaltasCadastradasNomeVendedor($nome_vendedor,$dias);
        if(!$registry){
            $registry = new model_controle_faltas([
                "cpf_vendedor"=> 0,
                "nome_vendedor"=> 0,
                'data_falta'=> 0, 
                'responsavel_cadastro'=> 'sem informação',
                'tipo_ausencia'=> 0,
                'descricao_ausencia'=> 0,
                'data_hora_cadastro'=> 0
            ]);
            
        }
    
        
        return $registry;
        
    }

    public static function CadastrarFaltas($dados){
        $registry = self::InsertFaltasVendedorCelesc($dados);
        if(!$registry){
            $registry = new model_controle_faltas([
                "cpf_vendedor"=> 0,
                "nome_vendedor"=> 0,
                'data_falta'=> 0, 
                'responsavel_cadastro'=> 'sem informação',
                'tipo_ausencia'=> 0,
                'descricao_ausencia'=> 0,
                'data_hora_cadastro'=> 0
            ]);
            
        }
    
        
        return $registry;
        
    }

    
    public static function pegarQualquerCoisa($userId){
        
    
        
        return 1;
        
    }
        



}






?>  