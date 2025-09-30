<?php

class model_pendencias extends Model {

    public static function relacao_vendas_pendentes_tratamento_supervior(){
       
      
        $registry = self::getOnerelacaoVendasPentendesAprovacaoSupervisor();
       
        if(!$registry){
            $registry = new model_pendencias([
    
                'id_cliente'=> 0, 
                'nome'=> 0,
                'cpf'=> 0,
                'data_venda'=> 0,
                'supervisor'=> 0,
                'motivo_cancelamento'=> 0
                
              
                
            ]);
            
        }
    
        
        return $registry;
        
    }
    public static function relacao_vendas_pendentes_tratamento_superviorComIds($supervisor,$motivo_cancelamento){
       
      
        $registry = self::getOnerelacaoVendasPentendesAprovacaoSupervisorComIds($supervisor,$motivo_cancelamento);
       
        if(!$registry){
            $registry = new model_pendencias([
    
                'id_cliente'=> 0, 
                'nome'=> 0,
                'cpf'=> 0,
                'data_venda'=> 0,
                'supervisor'=> 0,
                'motivo_cancelamento'=> 0
                
              
                
            ]);
            
        }
    
        
        return $registry;
        
    }

    public static function motivosPendenciasPorSUpervisor(){
       
      
        $registry = self::getOnePendenciasPOrMotivoDeCancelamentoEnel();
       
        
    
        
        return $registry;
        
    }

    public static function motivosDeSupervisao() {
        $sql = "SELECT * FROM wwagen_celesc_faturamento.motivos_cancelamento WHERE id=7 OR id=11";
        $result = Database::execute($sql);
        if ($result instanceof mysqli_result) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
    }
}

 