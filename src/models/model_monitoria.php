<?php

class model_monitoria extends Model {

   
    public static function relacao_vendas_pendentes_tratamento(){
       
      
        $registry = self::getOnerelacaoVendasPentendesAprovacao();
       
        if(!$registry){
            $registry = new model_monitoria([
    
                'id_cliente'=> 0, 
                'nome'=> 0,
                'cpf'=> 0,
                'data_venda'=> 0,
                'supervisor'=> 0
                
              
                
            ]);
            
        }
    
        
        return $registry;
        
    }

    public static function InsertVendaAprovadaEnelSP($dados){
        $registry = self::insertVendaPendenteAprovacaoEnel($dados);
        if(!$registry){
            $registry = new model_monitoria([
    
                'id_cliente'=> 0, 
                'id_responsavel'=> 0, 
                'data_hora_aprovacao'=> 0
                
            ]);
            
        }
    
        
        return $registry;
        
    }

    public static function relacao_vendas_pendentes_tratamento_monitoria(){
       
      
        $registry = self::getOnerelacaoVendasPentendesAprovacaoMonitoria();
       
        if(!$registry){
            $registry = new model_pendencias([
    
                'id_cliente'=> 0, 
                'nome'=> 0,
                'cpf'=> 0,
                'data_venda'=> 0,
                'supervisor'=> 0
                
              
                
            ]);
            
        }
    
        
        return $registry;
        
    }

}    