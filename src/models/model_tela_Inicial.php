<?php

class model_tela_Inicial extends Model {

    public static function total_vendas_pendentes_tratamento_auditoria(){

      
        $registry = self::getOneTotalVendasPentendesAprovacaoAuditoria();
  
        if(!$registry){
            $registry = new model_tela_inicial([
    
                'total_vendas_pendentes_tratamento_auditoria'=> 0
                
            ]);
            
        }
    
        
        return $registry;
        
    }

    public static function total_vendas_pendentes_tratamento_supervisor(){
       
      
        $registry = self::getOneTotalVendasPentendesAprovacaosupervisor();
       
        if(!$registry){
            $registry = new model_tela_inicial([
    
                'total_vendas_pendentes_tratamento_superviso'=> 0
                
            ]);
            
        }
    
        
        return $registry;
        
    }

    public static function total_vendas_hoje(){
       
      
        $registry = self::getOneTotalVendasHoje();
       
        if(!$registry){
            $registry = new model_tela_inicial([
    
                'total_vendas_hoje'=> 0
                
            ]);
            
        }
    
        
        return $registry;
        
    }

    public static function total_vendas_mes(){
       
      
        $registry = self::getOneTotalVendasMes();
       
        if(!$registry){
            $registry = new model_tela_inicial([
    
                'total_vendas_mes'=> 0
                
            ]);
            
        }
    
        
        return $registry;
        
    }

    public static function meta_mes(){
       
       
        $registry = self::getOneMetaMes();
       
        if(!$registry){
            $registry = ['meta_mes'=> 0];
            
        }
    
        
        return $registry;
        
    }

    public static function vendas_reprovadas_sem_gravacoes(){
       
        
        $registry = self::getOneVendasReprovadasSemGravacao();
        
        
        if(!$registry){
            $registry = ['Tot_vendas_sem_gravacoes'=> 0];
            
        }
        
        
        return $registry;
        
    }

    public static function proj_meta_mes(){
       
      
        $registry = self::getOneProjMetaMes();
       
        if(!$registry){
            $registry = [
    
                'projecao_meta'=> 0
                
            ];
            
        }
    
        
        return $registry;
        
    }






}    