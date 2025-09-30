<?php 
// model para pegar a relação de vendas em notas fiscais Redeassist




class model_relacao_nota_fiscal_em_massa_rede extends Model {
    protected static $tableName = "teste_dados";
        protected static $columns = [
            "vendaId",
            "valor",
            "dataCadastro",
            "dataVenda",
            "nome",
            "tipo",
            "cpfCnpj",
            "email",
            "fone",
            "logradouro",
            "numero",
            "cep",
            "complemento",
            "bairro",
            "cidade",
            "estado",
            "tom"
        ];


    // recebe a lista de clientes para emissão notas cpfl- clientes ativos
    public static function pegarRelacaoNotasMassaRedeAssistCpfl($quantidade,$tempo_descanso){

       
        $registry = self::getOneVendasCpflMassaRedeassist($quantidade,$tempo_descanso);
        
        if(!$registry){
            $registry = new model_relacao_nota_fiscal_em_massa_rede([
    
                'vendaId'=> 0, 
                'valor'=> 0,
                'dataCadastro'=> 0,
                'dataVenda'=> 0,
                'nome'=> 0,
                'tipo'=> 0,
                'cpfCnpj'=> 0,
                'email'=> 0,
                'fone'=> 0,
                'logradouro'=> 0,
                'numero'=> 0,
                'cep'=> 0,
                'complemento'=> 0,
                'bairro'=> 0,
                'cidade'=> 0,
                'estado'=> 0,
                'tom'=> 0
                
            ]);
            
        }
    
        
        return $registry;
        
    }

    // recebe a lista de clientes para emissão notas CELESC- clientes ativos
    public static function pegarRelacaoNotasMassaRedeAssistCelesc($quantidade,$tempo_descanso){

        $registry = self::getResultSetFromSelectRedeAssistMassaNotasCelesc($quantidade,$tempo_descanso);

        if(!$registry){
            $registry = new model_relacao_nota_fiscal_em_massa_rede([
    
                'vendaId'=> 0, 
                'valor'=> 0,
                'dataCadastro'=> 0,
                'dataVenda'=> 0,
                'nome'=> 0,
                'tipo'=> 0,
                'cpfCnpj'=> 0,
                'email'=> 0,
                'fone'=> 0,
                'logradouro'=> 0,
                'numero'=> 0,
                'cep'=> 0,
                'complemento'=> 0,
                'bairro'=> 0,
                'cidade'=> 0,
                'estado'=> 0,
                'tom'=> 0
                
            ]);
            
        }
    
        
        return $registry;
        
    }

    
    public static function pegarQualquerCoisa($userId){
        
    
        
        return 1;
        
    }
        
    public static function nfNotasEmMassaRede(){
        

        echo("estou aqui aaa");

        return 1;
    }


    public static function novacreateNfXml( $venda){
         $CNPJ = '05554582000171';
         $TOM_PRESTADOR = '8327';
         $TIPO_EMPRESARIAL = 'J';

         $cnpjPrestador = $CNPJ;
         $tipo = $venda["tipo"];
         $foneDDD = '';
         if($venda["fone"]) $foneDDD = substr($venda["fone"], 0, 3);
         $utilizarEnderecoXml = 1;
         $tomPrestador = $TOM_PRESTADOR;
         $nomeXml = "xml";
         $manipulador_arq = fopen($nomeXml,"w");
         $valor = str_replace('.',',',$venda["valor"]);
         
         $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\" ?>\n";
         $xml .= "<nfse>\n";
         $xml .= "<nf>\n";
         $xml .= "<valor_total>{$valor}</valor_total>\n";
         $xml .= "</nf>\n";
            $xml .= "<prestador>\n";
                $xml .= "<cpfcnpj>{$cnpjPrestador}</cpfcnpj>\n";
                $xml .= "<cidade>{$tomPrestador}</cidade>\n";
            $xml .= "</prestador>\n";
            $xml .= "<tomador>\n";
            $xml .= "<endereco_informado>$utilizarEnderecoXml</endereco_informado>\n";
                $xml .= "<tipo>{$venda["tipo"]}</tipo>\n";
                $xml .= "<identificador>34564</identificador>\n";
                $xml .= "<estado>{$venda["estado"]}</estado>\n";
                $xml .= "<cpfcnpj>{$venda["cpfCnpj"]}</cpfcnpj>\n";
            $xml .= "<nome_razao_social>{$venda["nome"]}</nome_razao_social>\n";
                $xml .= "<logradouro>{$venda["logradouro"]}</logradouro>\n";
                $xml .= "<email>{$venda["email"]}</email>\n";
                $xml .= "<numero_residencia>{$venda["numero"]}</numero_residencia>\n";
                $xml .= "<complemento>{$venda["complemento"]}</complemento>\n";
                $xml .= "<bairro>Centro</bairro>\n";
                $xml .= "<cidade>{$venda["tom"]}</cidade>\n";
                $xml .= "<cep>{$venda["cep"]}</cep>\n";
                $xml .= "<ddd_fone_comercial>{$foneDDD}</ddd_fone_comercial>\n";
                $xml .= "<fone_comercial>{$venda["fone"]}</fone_comercial>\n";
                $xml .= "<ddd_fone_residencial>{$foneDDD}</ddd_fone_residencial>\n";
                $xml .= "<fone_residencial>{$venda["fone"]}</fone_residencial>\n";
            $xml .= "</tomador>\n";
            $xml .= "<itens>\n";
                $xml .= "<lista>\n";
                    $xml .= "<tributa_municipio_prestador>1</tributa_municipio_prestador>\n";
                    $xml .= "<codigo_local_prestacao_servico>{$tomPrestador}</codigo_local_prestacao_servico>\n";
                    $xml .= "<codigo_item_lista_servico>1702</codigo_item_lista_servico>\n";
                    $xml .= "<descritivo>Prestação de serviços de teleatendimento e apoio administrativo</descritivo>\n";
                    $xml .= "<aliquota_item_lista_servico>3,00</aliquota_item_lista_servico>\n";
                    $xml .= "<situacao_tributaria>0</situacao_tributaria>\n";
                    $xml .= "<valor_tributavel>39,90</valor_tributavel>\n";
                $xml .= "</lista>\n";
            $xml .= "</itens>\n";
        $xml .= "</nfse>\n";
        
        fwrite($manipulador_arq,$xml);
       
       
        return $nomeXml;
      
    
         


        
    }

    public static function novacreateNf($nomeXml){

        $ipmUrl = 'https://ws-saojose.atende.net:7443/?pg=rest&service=WNERestServiceNFSe';
        $PASSWORD = 'Tls170676*';
        $CNPJ = '05554582000171';
         $cnpj = $CNPJ;
        $password = $PASSWORD;
        
        $cfile = curl_file_create($nomeXml,'text/xml','arquivo');

        

        $xmlData = array('xml' => $cfile);
        
        $ch = curl_init($ipmUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        
        
        
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Authorization: Basic ' . base64_encode("{$cnpj}:{$password}"),
            'Content-Type: multipart/form-data',
        ));

        curl_setopt($ch, CURLOPT_POSTFIELDS, $xmlData);

        $result = curl_exec($ch);
        
        if ($result) {
            return simplexml_load_string($result);
        }

        return [];
    
    
    }
    
    


}








?>