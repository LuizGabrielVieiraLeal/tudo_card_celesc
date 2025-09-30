<?php


class model_clientes extends Model {

    public static function pegarDadosClientes($cpf){
        
        $registry = self::getOneDadosClientes($cpf);
        if(!$registry){
            $registry = new model_clientes([

                'id_cliente'=> 0,
                'nome'=> 0,
                'cpf'=> 'sem informacao',
                'uc'=> 'sem informacao',
                'cidade'=> 0,
                'cep'=> 0,
                'data_nascimento'=> 0

            ]);

        }

        return $registry;

    }

    public static function atualizarDadosCLientes($dados){
        $registry = self::updateDadosClientes($dados);


        return $registry;

    }

    public static function atualizarDadosUc($dados){
        $registry = self::updateDadosUc($dados);


        return $registry;

    }
    public static function atualizarDadosEndereco($dados){
        $registry = self::updateDadosEndereco($dados);


        return $registry;

    }
}