<?php
class Model {

    protected static $tableName = "";
    protected static $columns = [];
    protected $values = [];

    function __construct($array){
        $this-> loadFromArray($array);

    }

    public static function toArray($obj) {
        $ref = new ReflectionClass($obj);
        $props = $ref->getProperties();

        $arr = [];
        foreach ($props as $prop) {
            $prop->setAccessible(true); // permite acessar atributos protegidos ou privados
            $arr[$prop->getName()] = $prop->getValue($obj);
        }

        return $arr;
    }

 // Pegar relação de dados dos clientes
 public static function getOneDadosClientes($cpf)
 {
     $class = get_called_class(); // retorna a class que foi chamada
     $result = static::getResultSetFromSelectDadosClientes($cpf);
     if ($result) {
         while ($registroContatos[] = mysqli_fetch_assoc($result)) {
         }
     } else {
         $registroContatos = 1;
     }

     return $registroContatos;
 }

 public static function getOnePendenciasPOrMotivoDeCancelamentoEnel(){
       
    $class = get_called_class(); // retorna a class que foi chamada
    $result = static::getResultSetFromSelectPendenciasPOrMotivoCancelamento();
    
    if(!empty($result)){
        while($motivosCancelamentos[] = mysqli_fetch_assoc($result)){
       
        
        }
    }
        
    return $motivosCancelamentos;
}

public static function getResultSetFromSelectPendenciasPOrMotivoCancelamento(){
        
    
    
    $sql = "SELECT 
            a.id_cliente,
            cl.nome,
            cl.cpf,
            cl.data_venda,
            eq.supervisor,
            m.motivo_cancelamento
            FROM 
                wwagen_celesc_faturamento.cancelamentos a
            LEFT JOIN 
                wwagen_celesc_faturamento.contratos b ON a.id_contrato = b.id
            LEFT JOIN 
                wwagen_celesc_faturamento.cancelamento_definitivo c ON c.id_cliente = a.id_cliente
            LEFT JOIN 
                wwagen_celesc_faturamento.motivos_cancelamento m ON a.id_motivo_cancelamento = m.id
            LEFT JOIN 
                wwagen_celesc_faturamento.clientes cl ON cl.id = a.id_cliente
            LEFT JOIN 
                wwagen_celesc_faturamento.vendedores v ON v.id = cl.id_vendedor
            LEFT JOIN 
                wwagen_celesc_faturamento.equipes eq ON eq.id = v.equipe
            WHERE 
                b.venda_cancelada = 1
                AND c.id_cliente IS NULL
                AND a.id_motivo_cancelamento IN (7, 11)
            GROUP BY 
                a.id_cliente";


    $result = Database:: getResultFromQuaryCelesc($sql);
    
    
    

    if($result->num_rows ===0){
        
        return null;
    }else{
        return $result;    
    }
}

public static function InsertCancelamentoDefinitivo($dados){  
    
    
    $sql = "INSERT INTO `wwagen_celesc_faturamento`.`cancelamento_definitivo`
    (`id_cliente`,
    `id_responsavel`,
    `data_hora_entrada`)
    VALUES
    (
        '{$dados['id_cliente'] }',
        '{$dados['id_responsavel'] }',
    current_timestamp());";

        
    
    $result = Database::executeSQL($sql);
    return $result;
}

public static function getOnerelacaoVendasPentendesAprovacaoSupervisorComIds($supervisor,$motivo_cancelamento){

    $class = get_called_class(); // retorna a class que foi chamada
    
    $result = static::getResultSetFromSelectRedeAssistVendasPendentesSupervisorComIds($supervisor,$motivo_cancelamento);
   
    
    if($result == null){
       
        return $result;    
    }
    
    while($listaVendasPendentesAprovacao[] = mysqli_fetch_assoc($result)){
       
        
    }
    
    return $listaVendasPendentesAprovacao;
 }
 
 public static function getResultSetFromSelectRedeAssistVendasPendentesSupervisorComIds($supervisor,$motivo_cancelamento){

            
    $sql = "SELECT 
    a.id_cliente as id_cliente,
    wwagen_celesc_faturamento.consulta_nome_cliente(a.id_cliente) as nome,
    wwagen_celesc_faturamento.consulta_cliente_cliente_com_id_cliente(a.id_cliente) as cpf,
    wwagen_celesc_faturamento.consulta_data_venda_com_id_cliente(a.id_cliente) as data_venda,
    wwagen_celesc_faturamento.consulta_equipe_vendedor('{$supervisor}') as supervisor,
    wwagen_celesc_faturamento.consulta_motivo_cancelamento(a.id_motivo_cancelamento) as motivo_cancelamento
    from wwagen_celesc_faturamento.cancelamentos a
     where 
     
     a.id_motivo_cancelamento = {$motivo_cancelamento}
     and wwagen_celesc_faturamento.consulta_cancelamento_definitivo(a.id_cliente)  = 0
	 
       
    
     order by data_venda desc
    limit 20";

    
    
    $result = Database::getResultFromQuarySantaAssistCelesc($sql);
    
    
    if($result->num_rows ===0){
        
        return null;
    }else{
       
        return $result;    
    }
}


public static function getOnerelacaoVendasPentendesAprovacao(){

    $class = get_called_class(); // retorna a class que foi chamada
    
    $result = static::getResultSetFromSelectRedeAssistVendasPendentes();
   
    
    if($result == null){
       
        return $result;    
    }
    
    while($listaVendasPendentesAprovacao[] = mysqli_fetch_assoc($result)){
       
        
    }
    
    return $listaVendasPendentesAprovacao;
 }

 // relação de clientes pendentes de aprovacao
 public static function getResultSetFromSelectRedeAssistVendasPendentes(){

            
    $sql = "SELECT 
                a.id as id_cliente,
                a.nome,
                a.cpf,
                a.data_venda,
                wwagen_celesc_faturamento.consulta_equipe_vendedor(1) as supervisor
            FROM wwagen_celesc_faturamento.clientes a
            LEFT JOIN wwagen_celesc_faturamento.vendas_aprovadas_para_envio_gravacoes va ON va.id_cliente = a.id
            LEFT JOIN wwagen_celesc_faturamento.cancelamentos vc ON vc.id_cliente = a.id
            LEFT JOIN wwagen_celesc_faturamento.cancelamento_definitivo cd ON cd.id_cliente = a.id
            WHERE va.id_cliente IS NULL AND vc.id_cliente IS NULL AND cd.id_cliente IS NULL
            ORDER BY a.data_venda DESC
            LIMIT 20";

    
    
    $result = Database::getResultFromQuarySantaAssistCelesc($sql);
    
    
    if($result->num_rows ===0){
        
        return null;
    }else{
       
        return $result;    
    }
}

public static function insertVendaPendenteAprovacaoEnel($dados){  // para inserir no banco de dados um determinado modelo
    
    
    
    $sql = "INSERT INTO `wwagen_celesc_faturamento`.`vendas_aprovadas_para_envio_gravacoes`
    (`id_cliente`,
    user_responsavel,
    `data_hora_aprovacao`)
    VALUES
    (
        '{$dados['id_cliente'] }',
        '{$dados['id_responsavel'] }',
    current_timestamp());";

        
    
    $result = Database::executeSQL($sql);
    return $result;
}


    public function loadFromArray($array){

        if($array){
            foreach($array as $key => $value){
                $this->$key = $value;
            }
        }
    }
    public static function getResultSetFromSelectDadosClientes($cpf)
    {
        $sql = "SELECT 
                    a.id AS id_cliente,
                    a.nome,
                    a.cpf,
                    (
                        SELECT u.unidade_consumidora 
                        FROM wwagen_celesc_faturamento.uc u 
                        WHERE u.id_cliente = a.id 
                        ORDER BY u.data_entrada DESC 
                        LIMIT 1
                    ) AS uc,
                    e.cidade,
                    e.cep,
                    a.data_nascimento

                FROM wwagen_celesc_faturamento.clientes a

                LEFT JOIN wwagen_celesc_faturamento.enderecos e
                    ON e.id_cliente = a.id

                WHERE a.cpf = '{$cpf}'
                LIMIT 1";

        $result = Database::getResultFromQuaryCelesc($sql);

        if ($result->num_rows === 0) {
            return null;
        } else {
            return $result;
        }
    }

    public function __get($key){
        return $this->values[$key];
    }

    public function __set($key, $value) {
        $this->values[$key] = $value;
    }

    // pegar apenas um user
     public static function getOne($filters = [], $columns = "*"){
       
        $class = get_called_class(); // retorna a class que foi chamada
        $result = static::getResultSetFromSelect($filters, $columns);
       
        // se existir retorno o assoc ou retorna null
        return $result ? new $class($result->fetch_assoc()) : null;
     }
     // pegar apenas um user
     public static function getOne2($filters = [], $columns = "*"){
       
        $class = get_called_class(); // retorna a class que foi chamada
        $result = static::getResultSetFromSelect($filters, $columns);
       
        // se existir retorno o assoc ou retorna null
        return $result ? new $class($result->fetch_assoc()) : null;
     }

     // pegar apenas um user para a Celesc
     public static function getOneCelesc($filters = [], $columns = "*"){
       
        $class = get_called_class(); // retorna a class que foi chamada
        $result = static::getResultSetFromSelectCelesc($filters, $columns);
       
        // se existir retorno o assoc ou retorna null
        return $result ? new $class($result->fetch_assoc()) : null;
     }

     // executar procedure dentro do banco celesc
    public static function getOneCelescProcedure($cpf)
    {
        
        $class = get_called_class(); // retorna a class que foi chamada
        $result = static::getResultSetFromSelectProcedureCelesc($cpf);

        // se existir retorno o assoc ou retorna null
        return $result ? new $class($result->fetch_assoc()) : null;
    }

     // Pegar relação de atendimentos sac e cancelamentos
     public static function getOneCelescAtendimentos($id_cliente){
       
        $class = get_called_class(); // retorna a class que foi chamada
        $result = static::getResultSetFromSelectAtendimentosCelesc($id_cliente);
        if($result){
            while($registroContatos[] = mysqli_fetch_assoc($result)){
           
            
            }
        }else{
            $registroContatos = 1;
        }
         
        
        return $registroContatos;
     }

     // Pegar relação de motivos de cancelamentos 
     public static function getOneCelescMotivosCancelamentos(){
       
        $class = get_called_class(); // retorna a class que foi chamada
        $result = static::getResultSetFromSelectCelescMotivosCancelamentos();
        while($motivosCancelamentos[] = mysqli_fetch_assoc($result)){
           
            
         }
         //print_r($registroContatos);
       
        // se existir retorno o assoc ou retorna null
        //return $result ? new $class($result->fetch_assoc()) : null;
        return $motivosCancelamentos;
     }

     


     // executar procedure dentro do banco celesc
     public static function getOneCelescProcedureUC($uc){
       
        $class = get_called_class(); // retorna a class que foi chamada
        $result = static::getResultSetFromSelectProcedureCelescUC($uc);
       
        // se existir retorno o assoc ou retorna null
        return $result ? new $class($result->fetch_assoc()) : null;
     }



    public static function get($filters = [], $columns = "*"){
        $objects = [];
        $result = static:: getResultSetFromSelect($filters, $columns = "*");

        
        $class = get_called_class();// retorna a class que foi chamada
         
        if($result){// se retornar algum resultado
            while($row = $result->fetch_assoc()){
                array_push($objects,new $class($row));
            }
        }
        return $objects;
    }


    //$columns = "*"
    public static function getResultSetFromSelect($filters = [], $columns = "*"){
        $sql = "SELECT ${columns} FROM " 
        . static:: $tableName
        . static:: getFilters($filters);
       // $sql = "SELECT * from users";
        $result = Database:: getResultFromQuary($sql);
        if($result->num_rows ===0){
            return null;
        }else{
            return $result;    
        }
    }
    // Celesc
    public static function getResultSetFromSelectCelesc($filters = [], $columns = "*"){
        $sql = "SELECT ${columns} FROM " 
        . static:: $tableName
        . static:: getFilters($filters);
       // $sql = "SELECT * from users";
        $result = Database:: getResultFromQuaryCelesc($sql);
        if($result->num_rows ===0){
            return null;
        }else{
            return $result;    
        }
    }
    // procedure para consulta de atendimentos
    // procedure para consulta de atendimentos
    public static function getResultSetFromSelectAtendimentosCelesc(
        $id_cliente = "111"
    ) {
        $sql = "SELECT 
         id, 
         id_cliente,
         wwagen_celesc_faturamento.consuta_id_cancelamento_com_id_cliente(a.id_cliente) as id_cancelamento,
         wwagen_celesc_faturamento.consulta_motivo_atendimento(a.id_motivo_atendimento) as motivo_atendimento, 
         telefone_contato_recebido,
         nome_contato_recebido,
         wwagen_celesc_faturamento.consulta_usuario(a.id_user) as user_responsavel,
         if(a.id_motivo_cancelamento = 0,'Sem Cacelamento Registrado', wwagen_celesc_faturamento.consuta_motivo_cancelamento(a.id_cliente)) as motivo_cancelamento,
         descricao_atendimento,
         data_hora_atendimento
         
          FROM wwagen_celesc_faturamento.registros_sac_cancelamento a  where id_cliente = {$id_cliente}  ";

          
        $result = Database::getResultFromQuaryCelesc($sql);

        if ($result->num_rows === 0) {
            return null;
        } else {
            return $result;
        }
    }
    public static function getcCheckCancellation($id_cliente){
        
        $sql = "SELECT * FROM wwagen_celesc_faturamento.cancelamentos WHERE id_cliente = '$id_cliente'";

        
        $result = Database::getResultFromQuaryCelesc($sql);

        return $result->num_rows;
    }

    public static function getOneDesfazerCancelamentoSupervisor($dados){
    
        $class = get_called_class(); // retorna a class que foi chamada
        
        $result = static::getResultSetFromSelectRedeAssistDesfazerCancelamentoSupervisor($dados);
           
        return $result;
     }
    
     // script para desfazer o cancelamento do supervisor
     public static function getResultSetFromSelectRedeAssistDesfazerCancelamentoSupervisor($dados){
        
                
        $sql = "DELETE FROM wwagen_celesc_faturamento.cancelamentos where id_cliente = '{$dados['id_cliente'] }';";
        
        
        $result = Database::executeSQL($sql);
        
        return $result;
    }

    public static function getOneDesfazerCancelamentoContratos($dados){

        $class = get_called_class(); // retorna a class que foi chamada
        
        $result = static::getResultSetFromSelectRedeAssistDesfazerCancelamentoContratos($dados);
       
           
        return $result;
     }
    
    
     // script para desfazer o cancelamento de contratos
     public static function getResultSetFromSelectRedeAssistDesfazerCancelamentoContratos($dados){
    
                
        $sql = "UPDATE `wwagen_celesc_faturamento`.`contratos`
        SET
        `venda_cancelada` = 0,
        `data_hora_cancelamento` = null,
        `id_cancelamento` = null
        
        WHERE `id_cliente` = '{$dados['id_cliente'] }'; ";
        
        $result = Database::executeSQL($sql);
           
            return $result;    
        
    }


    public static function getCelescGetMetasCadastradas($id)
    {
        $class = get_called_class(); // retorna a class que foi chamada
        $result = static::getResultSetFromGetSelectCelescListaMetasCadastradas(
            $id
        );

        if (!$result) {
            // se estiver vazio
            return [
                "id" => 0,
                "supervisor" => 0,
                "operacao" => 0,
                "mes_referencia" => 0,
                "meta_25" => 0,
                "meta_30" => "sem informacao",
                "meta_37" => 0,
                "dias_uteis" => 0,
                "feriados" => 0,
            ];
        }
        while ($metasCadastros[] = mysqli_fetch_assoc($result)) {
        }

        return $metasCadastros;
    }

    public static function getResultSetFromGetSelectCelescListaMetasCadastradas(
        $id
    ) {
        $sql = "SELECT id,
    wwagen_celesc_faturamento.consulta_equipe_vendedor(equipe) as supervisor,
    wwagen_celesc_faturamento.consulta_operacao_vendedor(operacao) as operador,
    mes_referencia,
    meta_25,
    meta_30,
    meta_37,
    equipe,
    operacao,
    dias_uteis FROM wwagen_celesc_faturamento.controle_metas where id = $id;";

        $result = Database::getResultFromQuaryCelesc($sql);

        if ($result->num_rows === 0) {
            return null;
        } else {
            return $result;
        }
    }


    //Atualizar dados cadastrais
    public static function updateCadastroMetaEnel($dados, $id)
    {
        // para inserir no banco de dados um determinado modelo

        $sql = "UPDATE `wwagen_celesc_faturamento`.`controle_metas`
    SET
    meta_25 = '{$dados["meta_2_5"]}',
    meta_30 = '{$dados["meta_3_0"]}',
    meta_37 = '{$dados["meta_3_7"]}',
    dias_uteis = '{$dados["dias_uteis"]}'
    WHERE id = '{$id}'";

        $result = Database::executeSQL($sql);

        return $result;
    }

    public static function insertCadastroMetaEnel($dados)
    {
        // para inserir no banco de dados um determinado modelo
        $sql = "INSERT INTO `wwagen_celesc_faturamento`.`controle_metas`
        (`mes_referencia`,
        `operacao`,
        `equipe`,
        `meta_25`,
        `meta_30`,
        `meta_37`,
        `data_entrada`,
        `user_cadastrou`,
        `data_hora_cadastro`,
        `dias_uteis`) 
        VALUES (
                '{$dados["ano_mes_cad_meta"]}',
                '{$dados["operacao"]}',
                '{$dados["supervisor"]}',
                '{$dados["meta_2_5"]}',
                '{$dados["meta_3_0"]}',
                '{$dados["meta_3_7"]}',
                curdate(),
                '{$dados["id_responsavel_atendimento"]}',
                current_timestamp(),
                '{$dados["dias_uteis"]}')";

        $result = Database::executeSQL($sql);
        return $result;
    }

    //Procurar no banco de dados se o cliente esta cancelado
    public static function getResultClientCanceledCelesc($id_client)
    {
        // Usando uma consulta preparada para prevenir SQL Injection
        $sql = "SELECT * FROM wwagen_celesc_faturamento.cancelamento_definitivo WHERE id_cliente = '$id_client'";

        $result = Database::getResultFromQuaryCelesc($sql);

        if ($result->num_rows === 0) {
            return null;
        } else {
            return $result;
        }
    }
     // procedure para consulta de atendimentos
    public static function getResultSetFromSelectCelescMotivosCancelamentos(){
        
         $sql = "SELECT 
         id,
         motivo_cancelamento
            
         FROM wwagen_celesc_faturamento.motivos_cancelamento order by motivo_cancelamento";
 
 
         $result = Database:: getResultFromQuaryCelesc($sql);
         

         if($result->num_rows ===0){
             return null;
         }else{
             return $result;    
         }
     }
     
// procedure celesc

public static function getResultSetFromSelectProcedureCelesc(
    $cpf
) {
    
    $sql = "SELECT  
            a.id AS id_cliente,
            a.cpf,
            afd.Codigo_da_unidade_consumidora AS unidade_consumidora,
            a.nome AS nome_cliente,
            IF(c.id IS NULL, 'ATIVO', 'CANCELADO') AS situacao,
            a.data_venda,
            c.data_cancelamento,
            mc.motivo_cancelamento,
            IF(v.nome_vendedor IS NULL, 'cadastrar vendedor', v.nome_vendedor) AS vendedor,
            IF(u.name IS NULL, 'Sem registro', u.name) AS responsavel_cancelamento

        FROM wwagen_celesc_faturamento.clientes a
        LEFT JOIN wwagen_celesc_faturamento.arquivo_faturamento_detail afd ON afd.cpf_cnpj_do_cliente = a.cpf
        LEFT JOIN wwagen_celesc_faturamento.cancelamentos c ON c.id_cliente = a.id
        LEFT JOIN wwagen_celesc_faturamento.motivos_cancelamento mc ON mc.id = c.id_motivo_cancelamento
        LEFT JOIN wwagen_celesc_faturamento.vendedores v ON v.id = a.id_vendedor
        LEFT JOIN wwagen_usuarios.users u ON u.id = c.id_responsavel_cancelamento

        WHERE a.cpf = '{$cpf}'
        LIMIT 1
    ";

    $result = Database::getResultFromQuaryCelesc($sql);
    
    if ($result->num_rows === 0) {
        return null;
    } else {
        
        return $result;
    }
}
    
    public static function getResultSetFromSelectProcedureCelescUC($uc = '1111111111'){
         $sql = "SELECT a.id_cliente as id_cliente, 
        wwagen_celesc_faturamento.cunsulta_cpf(a.id_cliente) as cpf,
        a.unidade_consumidora as unidade_consumidora,
        wwagen_celesc_faturamento.consulta_nome_cliente(a.id_cliente) as nome_cliente,
        wwagen_celesc_faturamento.consulta_situacao(a.id_cliente) as situacao, 
        a.data_entrada as data_venda,
        wwagen_celesc_faturamento.consuta_data_cancelamento(a.id_cliente) as data_cancelamento,
        wwagen_celesc_faturamento.consuta_motivo_cancelamento(a.id_cliente) as motivo_cancelamento, 
        wwagen_celesc_faturamento.consulta_vendedor(wwagen_celesc_faturamento.cosulta_id_vendedor(a.id_cliente)) as vendedor, 
        wwagen_celesc_faturamento.consulta_responsavel_cancelamento(a.id_cliente) as responsavel_cancelamento 
        from wwagen_celesc_faturamento.uc a 
          WHERE a.unidade_consumidora = {$uc} LIMIT 1";
 
        
         $result = Database:: getResultFromQuaryCelesc($sql);
         if($result->num_rows ===0){
             return null;
         }else{
             return $result;    
         }
     }


    // tratando as clausulas where
    private static function getFilters($filters){
        $sql ="";

        if(count($filters)> 0){
            $sql .=" Where 1 = 1";
            foreach($filters as $column => $value){
                $sql .=" AND ${column} = " . static::getFormatedValue($value);// chamando o metodo para formatar o valor ex: string 
            }
        }
        return $sql;

    }

    private static function getFormatedValue($value){
        if(is_null($value)){
            return "null";
        }elseif(gettype($value) === "string"){
            return "'${value}'";
        }else{
            return $value;
        }

    }


    // Pegar relação de possiveis atendimentos 
    public static function getOneCelescMotivosAtendimentos(){
       
        $class = get_called_class(); // retorna a class que foi chamada
        $result = static::getResultSetFromSelectCelescMotivosAtendimentos();
        while($motivosCancelamentos[] = mysqli_fetch_assoc($result)){
           
            
         }
         //print_r($registroContatos);
       
        // se existir retorno o assoc ou retorna null
        //return $result ? new $class($result->fetch_assoc()) : null;
        return $motivosCancelamentos;
     }

      // possiveis atendimentos lista
    public static function getResultSetFromSelectCelescMotivosAtendimentos(){
        
         $sql = "SELECT 
                id,
                motivo_atendimento
        
                FROM wwagen_celesc_faturamento.motivos_atendimentos order by motivo_atendimento";


        $result = Database:: getResultFromQuaryCelesc($sql);
        

        if($result->num_rows ===0){
            return null;
        }else{
            return $result;    
        }
    }

    // Chamar a relação de metas cadastradas
    public static function getCelescMetasCadastradas($ano, $mes, $operacao, $supervisor){
       
        $class = get_called_class(); // retorna a class que foi chamada
        $result = static::getResultSetFromSelectCelescListaMetasCadastradas($ano, $mes, $operacao, $supervisor);
        
        if(!$result){// se estiver vazio
            return [
                "id"=> 0,
                'mes_referencia'=> 0, 
                'meta_25'=> 0,
                'meta_30'=> 'sem informacao',
                'meta_37'=> 0,
                'dias_uteis'=> 0,
                'feriados'=> 0
            ];
        }
        while($metasCadastros[] = mysqli_fetch_assoc($result)){
           
            
         }
        
        return $metasCadastros;
     }

     // recebe sql da lista metas Cadastradas
     public static function getResultSetFromSelectCelescListaMetasCadastradas(
        $ano,
        $mes,
        $operacao,
        $supervisor
    ) {
        $sql = "SELECT 

    id,
    wwagen_celesc_faturamento.consulta_equipe_vendedor(equipe) as supervisor,
    wwagen_celesc_faturamento.consulta_operacao_vendedor(operacao) as operacao,
    mes_referencia,
    meta_25,
    meta_30,
    meta_37,
    dias_uteis,
    wwagen_celesc_faturamento.consulta_feriados({$ano},{$mes}) as feriados
    
    
    FROM wwagen_celesc_faturamento.controle_metas 
     where operacao = {$operacao} and equipe = {$supervisor} and year(mes_referencia) = {$ano} and month(mes_referencia) = {$mes}";

        $result = Database::getResultFromQuaryCelesc($sql);

        if ($result->num_rows === 0) {
            return null;
        } else {
            return $result;
        }
    }

    

   // Chamar a relação de feriados cadastrados
   public static function getCelescFeriadosCadastrados($ano,$mes){
       
    $class = get_called_class(); // retorna a class que foi chamada
    $result = static::getResultSetFromSelectCelescListaFeriadosCadastrados($ano,$mes);
    
    if(!$result){// se estiver vazio
        return [
            "id"=> 0,
            'mes_referencia'=> 0, 
            'data_evento'=> 0, 
            'descricao'=> 'sem informação',
            'data_hora_registro'=> 0,
            'user_responsavel'=> 0
        ];
    }
    while($metasCadastros[] = mysqli_fetch_assoc($result)){
       
        
     }
    
    return $metasCadastros;
 }


 // recebe sql da lista feriados cadastrados
 public static function getResultSetFromSelectCelescListaFeriadosCadastrados($ano,$mes){
        
    $sql = "SELECT 
         id,
         substring(data_evento,1,7) as mes_referencia,
        data_evento,        
        descricao,
        data_hora_registro,
        wwagen_celesc_faturamento.consulta_usuario(user_responsavel) as user_responsavel
    
     FROM wwagen_celesc_faturamento.feriados_dias_sem_metas where year(data_evento)= {$ano} and month(data_evento)= {$mes}";


   $result = Database:: getResultFromQuaryCelesc($sql);
   

   if($result->num_rows ===0){
       return null;
   }else{
       return $result;    
   }
}

// consulta de vendedores

// Chamar a relação de vendedores cadastrados
public static function getCelescVendedorCadastrado($cpf){
       
    $class = get_called_class(); // retorna a class que foi chamada
    $result = static::getResultSetFromSelectCelescListaVendedorCadastrado($cpf);
    
    if(!$result){// se estiver vazio
        return [
            "id"=> 0,
            'cpf'=> 0, 
            'nome_vendedor'=> 0, 
            'situacao'=> 0, 
            'operacao'=> 'sem informação',
            'equipe'=> 0,
            'user_cadastrou'=> 0,
            'data_hora_cadastro'=> 11
        ];
    }
    
        while($metasCadastros[] = mysqli_fetch_assoc($result)){
       
        
        }
   
    
    
    return $metasCadastros;
   

   
 }


 // recebe sql da lista feriados cadastrados
 public static function getResultSetFromSelectCelescListaVendedorCadastrado($cpf){
        
    $sql = "SELECT 
    a.id as id,
    a.cpf as cpf,
    a.nome_vendedor as nome_vendedor,
    a.situacao as situacao,
    wwagen_celesc_faturamento.consulta_operacao_vendedor(a.operacao) as operacao,
    wwagen_celesc_faturamento.consulta_equipe_vendedor(a.equipe) as equipe,
    wwagen_celesc_faturamento.consulta_responsavel(a.user_cadastrou) as user_cadastrou,
    a.data_hora_cadastro as data_hora_cadastro
    
     FROM  wwagen_celesc_faturamento.vendedores a
      where cpf = {$cpf}";


   $result = Database:: getResultFromQuaryCelesc($sql);
   

   if($result->num_rows ===0){
       return null;
   }else{
       return $result;    
   }
}
public static function getOneRelacaoSupervisores()
{
    $class = get_called_class(); // retorna a class que foi chamada

    $result = static::getResultSetFromSelectRedeAssistRelacaoSupervisores();

    if ($result == null) {
        return $result;
    }

    while ($listaVendasPendentesAprovacao[] = mysqli_fetch_assoc($result)) {
    }

    return $listaVendasPendentesAprovacao;
}

public static function getResultSetFromSelectRedeAssistRelacaoSupervisores()
{
    $sql = "SELECT
    id as id,
     supervisor as nome_supervisor
    FROM wwagen_celesc_faturamento.equipes;";

    $result = Database::getResultFromQuarySantaAssistCelesc($sql);

    if ($result->num_rows === 0) {
        return null;
    } else {
        return $result;
    }
}
public static function getOneRelacaoUnidades()
{
    $class = get_called_class(); // retorna a class que foi chamada

    $result = static::getResultSetFromSelectRelacaoUnidades();

    if ($result == null) {
        return $result;
    }

    while ($listaVendasPendentesAprovacao[] = mysqli_fetch_assoc($result)) {
    }

    return $listaVendasPendentesAprovacao;
}


public static function getOnerelacaoOperacoes()
    {
        $class = get_called_class(); // retorna a class que foi chamada

        $result = static::getResultSetFromSelectRedeAssistRelacaoOperacoes();

        if ($result == null) {
            return $result;
        }

        while ($listaVendasPendentesAprovacao[] = mysqli_fetch_assoc($result)) {
        }

        return $listaVendasPendentesAprovacao;
    }

    public static function getResultSetFromSelectRedeAssistRelacaoOperacoes()
    {
        $sql = "SELECT
        id as id,
         operacao as nome_operacao
        FROM wwagen_celesc_faturamento.operacoes;";

        $result = Database::getResultFromQuarySantaAssistCelesc($sql);

        if ($result->num_rows === 0) {
            return null;
        } else {
            return $result;
        }
    }

    




// Chamar a relação de faltas cadastradas
public static function getCelescFaltasCadastradasCpf($cpf,$dias){
       
    $class = get_called_class(); // retorna a class que foi chamada
    $result = static::getResultSetFromSelectCelescListaFaltasCadastradasCPF($cpf,$dias);
    
    if(!$result){// se estiver vazio
        return [
            "cpf_vendedor"=> 6,
            'nome_vendedor'=> 0, 
            'data_falta'=> 0, 
            'responsavel_cadastro'=> 'sem informação',
            'tipo_ausencia'=> 0,
            'descricao_ausencia'=> 0,
            'data_hora_cadastro'=> 0
        ];
    }
    while($faltasCadastros[] = mysqli_fetch_assoc($result)){
       
        
     }
    
    return $faltasCadastros;
 }

 // recebe sql da lista faltas cadastradas
 public static function getResultSetFromSelectCelescListaFaltasCadastradasCPF(
    $cpf,
    $dias
) {
    $sql = "SELECT 
            v.cpf AS cpf_vendedor,
            COALESCE(v.nome_vendedor, 'cadastrar vendedor') AS nome_vendedor,
            a.data_falta,
            u.name AS responsavel_cadastro,  
            t.nome AS tipo_ausencia,
            a.descricao_ausencia,
            a.data_hora_cadastro
        FROM 
            wwagen_celesc_faturamento.controle_faltas AS a
        JOIN 
            wwagen_celesc_faturamento.vendedores v ON a.id_vendedor = v.id
        LEFT JOIN 
            wwagen_usuarios.users u ON a.responsavel_cadastro = u.id  
        LEFT JOIN 
            wwagen_celesc_faturamento.tipos_ausencias t ON a.tipo_ausencia = t.id
        WHERE 
            a.data_falta >= (CURDATE() - INTERVAL {$dias} DAY)
            AND v.cpf = '{$cpf}'
        ORDER BY
            a.data_falta DESC
    ";


    $result = Database::getResultFromQuaryCelesc($sql);

    if ($result->num_rows === 0) {
        return null;
    } else {
        return $result;
    }
}

// Chamar a relação de faltas cadastradas po nome
public static function getCelescFaltasCadastradasNomeVendedor($nome_vendedor,$dias){
       
    $class = get_called_class(); // retorna a class que foi chamada
    $result = static::getResultSetFromSelectCelescListaFaltasCadastradasNomeVendedor($nome_vendedor,$dias);
    
    if(!$result){// se estiver vazio
        return [
            "cpf_vendedor"=> 0,
            'nome_vendedor'=> 0, 
            'data_falta'=> 0, 
            'responsavel_cadastro'=> 'sem informação',
            'tipo_ausencia'=> 0,
            'descricao_ausencia'=> 0,
            'data_hora_cadastro'=> 0
        ];
    }
    while($faltasCadastros[] = mysqli_fetch_assoc($result)){
       
        
     }
    
    return $faltasCadastros;
 }

 // recebe sql da lista faltas cadastradas
 public static function getResultSetFromSelectCelescListaFaltasCadastradasNomeVendedor(
    $nome_vendedor,
    $dias
) {
    $sql = "SELECT 
                v.cpf AS cpf_vendedor,
                COALESCE(v.nome_vendedor, 'cadastrar vendedor') AS nome_vendedor,
                a.data_falta,
                u.name AS responsavel_cadastro,
                t.nome AS tipo_ausencia,
                a.descricao_ausencia,
                a.data_hora_cadastro
            FROM 
                wwagen_celesc_faturamento.controle_faltas AS a
            JOIN 
                wwagen_celesc_faturamento.vendedores v ON a.id_vendedor = v.id
            LEFT JOIN 
                wwagen_usuarios.users u ON a.responsavel_cadastro = u.id
            LEFT JOIN 
                wwagen_celesc_faturamento.tipos_ausencias t ON a.tipo_ausencia = t.id
            WHERE 
                a.data_falta >= (CURDATE() - INTERVAL $dias DAY)
                AND ('{$nome_vendedor}' = '' OR LOWER(REPLACE(TRIM(v.nome_vendedor), ' ', '')) LIKE LOWER(REPLACE(TRIM(CONCAT('%', '{$nome_vendedor}', '%')), ' ', '')))
            ORDER BY 
                a.data_falta DESC;
        ";

    $result = Database::getResultFromQuaryCelesc($sql);

    if ($result->num_rows === 0) {
        return null;
    } else {
        return $result;
    }
}

    public function insert(){  // para inserir no banco de dados um determinado modelo
        //implode pega um array e transforma e uma string - "," a vigula foi o separador escolhidos

        $sql = "INSERT INTO " . static::$tableName . " (" 
        . implode(",",static::$columns) . " ) VALUES (";

        foreach (static::$columns as $col) {
           $sql .= static::getFormatedValue($this->$col) . ",";
        }
        $sql[strlen($sql) - 1] = ")";
        $id = Database::executeSQL($sql);
        $this->id = $id;
    }


 
// metodo de insert no banco de cancelamento celesc
public static function insertCancelamentoCelesc($dados)
{
    // para inserir no banco de dados um determinado modelo

    $sql = "INSERT INTO wwagen_celesc_faturamento.cancelamentos 
    (id_cliente, 
    id_contrato,
    id_motivo_cancelamento,
    descricao, 
    data_cancelamento,
    data_hora_cancelamento,
    id_responsavel_cancelamento) 
    VALUES (
    '{$dados["id_cliente"]}', 
    wwagen_celesc_faturamento.consulta_id_contrato('{$dados["id_cliente"]}'),
    '{$dados["id_motivo_cancelamento"]}', 
    '{$dados["descricao"]}',
    curdate(),
    current_timestamp(), 
    {$dados["id_responsavel_atendimento"]})";
    
    
    $result = Database::executeSQL($sql);
    return $result;
}

// Desfazer o cancelamento definitivo da supervisão
public static function getOneDesfazerCancelamentoDefinitivoSupervisor(
    $id_cliente
) {
    $class = get_called_class(); // retorna a class que foi chamada

    $result = static::getResultSetFromSelectRedeAssistDesfazerCancelamentoDefinitivoSupervisor(
        $id_cliente
    );

    return $result;
}

// script para desfazer o cancelamento definitivo do supervisor
public static function getResultSetFromSelectRedeAssistDesfazerCancelamentoDefinitivoSupervisor(
    $id_cliente
) {
    $sql = "DELETE FROM wwagen_celesc_faturamento.cancelamento_definitivo where id_cliente = '{$id_cliente}';";
    //$sql = "DELETE FROM wwagen_celesc_faturamento.cancelamento_definitivo where id_cliente = 13";

    $result = Database::executeSQL($sql);

    return $result;
}

public static function insertCancelamentoCelesc2($dados){  // para inserir no banco de dados um determinado modelo
    
        
    $sql = "INSERT INTO wwcrmr_santaassist_celesc.cancelamentos 
    (id_cliente, 
    id_motivo_cancelamento,
    descricao, 
    data_cancelamento,
    data_hora_cancelamento,
    id_responsavel_cancelamento) 
    VALUES (?,?,?,curdate(),current_timestamp(),?)";
    
    $conexao = Database::getConnectionCelesc();
    $stmt = $conexao->prepare($sql);
    $parametros = [
        $dados["id_cliente"],
        $dados["id_motivo_cancelamento"],
        $dados["descricao"],
        $dados["id_responsavel_atendimento"]
              
    ];

    // s de string das colunas nome, data, email, site
        // i de int de filhos
        // d decimal de salario
        $stmt->bind_param("iisi",...$parametros); 


    echo("chegou aqui");
        
    
    $result = $stmt->execute();
    

    return $result;
}

// metodo de insert no banco de SAC celesc
// metodo de insert no banco de SAC celesc
public static function insertSACCelesc($dados)
{
    // para inserir no banco de dados um determinado modelo

    $sql = "INSERT INTO `wwagen_celesc_faturamento`.`registros_sac_cancelamento` 
(`id_cliente`,
 `id_motivo_atendimento`,
  `telefone_contato_recebido`,
   `nome_contato_recebido`,
    `id_user`,
     `id_motivo_cancelamento`,
      `descricao_atendimento`,
       `data_hora_atendimento`)
 VALUES 
 ('{$dados["id_cliente"]}', 
 '{$dados["id_motivo_atendimento"]}', 
 '{$dados["telefone_contato"]}',
  '{$dados["responsavel_contato"]}', 
  '{$dados["id_responsavel_atendimento"]}',
   '{$dados["id_motivo_cancelamento"]}',
    '{$dados["descricao"]}', 
    current_timestamp());";
    $result = Database::executeSQL($sql);
    return $result;
}

 // processo de atualização dos dados da tabela clientes
 public static function updateDadosClientes($dados)
 {
     $class = get_called_class(); // retorna a class que foi chamada

     $result = static::getResultSetFromSelectUpdateClientes($dados);

     return $result;
 }

 // script para realizar update da tabelas clientes
 public static function getResultSetFromSelectUpdateClientes($dados)
 {
     $sql = "UPDATE `wwagen_celesc_faturamento`.`clientes`
 SET
 cpf = '{$dados["cpf"]}',
 data_nascimento = '{$dados["data_nascimento"]}',
 nome = '{$dados["nome"]}'
 WHERE id = {$dados["id_cliente"]}";

     $result = Database::executeSQL($sql);

     return $result;
 }

 public static function updateDadosUc($dados)
    {
        $class = get_called_class(); // retorna a class que foi chamada

        $result = static::getResultSetFromSelectUpdateUC($dados);

        return $result;
    }

    // script para realizar update da tabelas clientes
    public static function getResultSetFromSelectUpdateUC($dados)
    {
        $sql = "UPDATE `wwagen_celesc_faturamento`.`uc`
    SET
    unidade_consumidora = '{$dados["uc"]}'
    WHERE id_cliente = {$dados["id_cliente"]}";

        $result = Database::executeSQL($sql);

        return $result;
    }

    public static function updateDadosEndereco($dados)
    {
        $class = get_called_class(); // retorna a class que foi chamada

        $result = static::getResultSetFromSelectUpdateEndereco($dados);

        return $result;
    }

    // script para realizar update da tabelas clientes
    public static function getResultSetFromSelectUpdateEndereco($dados)
    {
        $sql = "UPDATE `wwagen_celesc_faturamento`.`enderecos`
    SET
    cidade = '{$dados["cidade"]}',
    cep = '{$dados["cep"]}'
    WHERE id_cliente = {$dados["id_cliente"]}";

        $result = Database::executeSQL($sql);

        return $result;
    }

// metodo de insert no banco de nao perturbe celesc
public static function insertNaoPerturbeCelesc($dados){  // para inserir no banco de dados um determinado modelo
    
        
    $sql = "INSERT INTO `wwagen_celesc_faturamento`.`nao_perturbe` 
    (`cpf`,
     `nome_cliente`,
     `nome_contato_telefonico`,
     `numero_telefone`,
     `user_responsavel`,
     `detalhamento`,
     `data_hora_entrada`) 
     VALUES (
     '{$dados['cpf'] }',
     '{$dados['nome_cliente'] }',
     '{$dados['responsavel_contato'] }',
     '{$dados['telefone_contato'] }',
     '{$dados['id_responsavel_cadastro'] }',
     '{$dados['descricao'] }',
     current_timestamp()
     );";

        
    
    $result = Database::executeSQL($sql);
    return $result;
}

// metodo de insert no banco de metas celesc
public static function insertCadastroMetaCelesc($dados){  // para inserir no banco de dados um determinado modelo
    
        
    $sql = "INSERT INTO `wwagen_celesc_faturamento`.`controle_metas`
        (`mes_referencia`,
        `meta_25`,
        `meta_30`,
        `meta_37`,
        `operacao`,
        `data_entrada`,
        `user_cadastrou`,
        `data_hora_cadastro`,
        `dias_uteis`) 
        VALUES (
                '{$dados['ano_mes_cad_meta'] }',
                '{$dados['meta_2_5'] }',
                '{$dados['meta_3_0'] }',
                '{$dados['meta_3_7'] }',
                '1',
                curdate(),
                '{$dados['id_responsavel_atendimento'] }',
                current_timestamp(),
                '{$dados['dias_uteis'] }')";

        
    
    $result = Database::executeSQL($sql);
    return $result;
}

// metodo de insert no banco de cadastro feriados celesc
public static function insertCadastroFeriadoCelesc($dados){  // para inserir no banco de dados um determinado modelo
    
        
    $sql = "INSERT INTO `wwagen_celesc_faturamento`.`feriados_dias_sem_metas` 
         (`data_evento`,
        `descricao`,
        `data_hora_registro`,
        `user_responsavel`)
        VALUES (
            '{$dados['data_cad_feriado'] }',
            '{$dados['descricao'] }',
            current_timestamp(),
            '{$dados['id_responsavel_atendimento'] }')";

        
    
    $result = Database::executeSQL($sql);
    return $result;
}

// metodo de update no banco de cadastro vededor celesc
public static function UpdateCadastroVendedorCelescm($dadosAlterar){  // para inserir no banco de dados um determinado modelo
    
        
    $sql = "UPDATE `wwagen_celesc_faturamento`.`vendedores`
    SET
    `situacao` = '{$dadosAlterar['alterar_situacao'] }',
    `operacao` = '{$dadosAlterar['alterar_operacao'] }',
    `equipe` = {$dadosAlterar['alterar_equipe'] },
    `user_cadastrou` ={$dadosAlterar['id_responsavel_cadastro'] },
    `data_hora_cadastro` = current_timestamp()
    WHERE `CPF` = '{$dadosAlterar['cpf'] }'";

        
    
    $result = Database::executeSQL($sql);
    return $result;
}

// metodo de Insert no banco de cadastro vededor celesc
public static function InsertCadastroVendedorCelesc($dados){  // para inserir no banco de dados um determinado modelo
    
        
    $sql = "INSERT INTO `wwagen_celesc_faturamento`.`vendedores`
     (`cpf`,
    `nome_vendedor`,
    `situacao`, 
    `operacao`,
    `equipe`,
    `user_cadastrou`,
    `data_hora_cadastro`)
    VALUES (
        '{$dados['cadastrar_cpf'] }',
        '{$dados['cadastrar_nome_vendedor'] }',
        'ATIVO',
        '{$dados['cadastrar_operacao'] }',
        '{$dados['cadastrar_equipe'] }',
        '{$dados['id_responsavel_cancelamento'] }',
        current_timestamp())";

        
    
    $result = Database::executeSQL($sql);
    return $result;
}

// metodo de Insert no banco de cadastro faltas dos vendedores Celesc
public static function InsertFaltasVendedorCelesc($dados)
    {
        // para inserir no banco de dados um determinado modelo

        $sql = "INSERT INTO `wwagen_celesc_faturamento`.`controle_faltas` 
    (`id_vendedor`,
     `data_falta`,
      `responsavel_cadastro`,
       `tipo_ausencia`,
        `descricao_ausencia`,
         `data_hora_cadastro`) 
         VALUES (
            wwagen_celesc_faturamento.consulta_id_vendedor_com_cpf('{$dados["cpf"]}'),
            '{$dados["data_falta"]}',
            '{$dados["id_responsavel_cancelamento"]}',
             '{$dados["tipo_falta"]}', 
            '{$dados["descricao_falta"]}',
            current_timestamp())";
        
        $result = Database::executeSQL($sql);
        return $result;
    }

public static function seguranca($dado){

    $dado1 = str_replace("DELETE","",$dado);
    $dado2 = str_replace("UPDATE","",$dado1);
    $dado3 = str_replace("INSERT","",$dado2);
    $dado4 = str_replace("SELECT","",$dado3);

    return  $dado4;
    
}

// gestão de usuarios 

// Pegar relação de cargos para acessos
public static function getOneCargosUsuarios(){
       
    $class = get_called_class(); // retorna a class que foi chamada
    $result = static::getResultSetFromSelectCargos();
    while($motivosCancelamentos[] = mysqli_fetch_assoc($result)){
       
        
     }
     
    return $motivosCancelamentos;
 }

  // procedure para consulta de opserações
  public static function getResultSetFromSelectCargos(){
        
 
        
    $sql = "SELECT id as id,
    cargo as cargo FROM wwagen_usuarios.cargos";

    
    $result = Database:: getResultFromQuaryCelesc($sql);
    

    if($result->num_rows ===0){
        return null;
    }else{
        return $result;    
    }
}

// Pegar relação de operações para acessos _____________________________________________________________
public static function getOneOperacoes(){
       
    $class = get_called_class(); // retorna a class que foi chamada
    $result = static::getResultSetFromSelectOperacoes();
    while($motivosCancelamentos[] = mysqli_fetch_assoc($result)){
       
        
     }
     
    return $motivosCancelamentos;
 }

  // procedure para consulta de opserações
  public static function getResultSetFromSelectOperacoes(){
        
 
        
    $sql = "SELECT id as id,
    operacao as operacao,
    empresa as empresa
     FROM wwagen_usuarios.operacoes";


    $result = Database:: getResultFromQuaryCelesc($sql);
    

    if($result->num_rows ===0){
        return null;
    }else{
        return $result;    
    }
}

// updete usuario ----------------------------------------------------------------------------------
public static function UpdateDadosUsuario($dadosUpdate){  
     
    if($dadosUpdate['end_date']){
        $enddate_ =  "`end_date` = '{$dadosUpdate['end_date']}',";
    }else{
        $enddate_ = " ";    
    }

    $enddate_ =  
    $sql = "UPDATE `wwagen_usuarios`.`users`
    SET
    `password` = '{$dadosUpdate['password']}',".

    $enddate_ .
    
    "`cargo` = {$dadosUpdate['cargo']},
    `operacao` = {$dadosUpdate['operacao']}
    
    WHERE `id` = {$dadosUpdate['id']}";

        
    
    $result = Database::executeSQL($sql);
    return $result;
}

// Insert Usuario ----------------------------------------------------------------------------------------


public static function InsertCadastroUsers($dados_cadastro){  
    
        
    $sql = "INSERT INTO 
    `wwagen_usuarios`.`users` 
    (`name`, 
    `password`,
    `login_user`,
    `email`,
    `cargo`, 
    `operacao`,
    `start_date`)
    VALUES
    ('{$dados_cadastro['name_user']}',
    '{$dados_cadastro['cadastrar_senha']}',
    '{$dados_cadastro['login_user']}',
    '{$dados_cadastro['email']}',
    '{$dados_cadastro['cargo_user']}',
    '{$dados_cadastro['operacao_user']}',
    '{$dados_cadastro['start_date']}')";

        
    $result = Database::executeSQL($sql);
    return $result;
}

// ---------------------------------------------------emissão de notas

// Pegar relação de vendas para emissão de notas CPFL
public static function getOneVendasCpflMassaRedeassist($quantidade,$tempo_descanso){
       
    $class = get_called_class(); // retorna a class que foi chamada
    
    $result = static::getResultSetFromSelectRedeAssistMassaNotas($quantidade,$tempo_descanso);
   
    
    if($result == null){
       
        return $result;    
    }
    
    while($vendasEmMassaRedeAssistCpfl[] = mysqli_fetch_assoc($result)){
       
        
    }
    
    return $vendasEmMassaRedeAssistCpfl;
 }

 // relação de notas a emitir Rede cpfl
 public static function getResultSetFromSelectRedeAssistMassaNotas($quantidade,$tempo_descanso){

    if($quantidade >100){// limitador de 100 notas por vez
        $quantidade =100;
    }

    if($tempo_descanso == 1){// nunca gerado
        $tempo = "g.contrato is null";   
    }elseif ($tempo_descanso == 2) {
        $tempo = "DATEDIFF(current_timestamp(), g.dataEntrada) >= 30";  
    }elseif($tempo_descanso == 3){
        $tempo = "DATEDIFF(current_timestamp(), g.dataEntrada) >= 60";     
    }elseif($tempo_descanso == 4){
        $tempo = "DATEDIFF(current_timestamp(), g.dataEntrada) >= 90";  
    }
        
    $sql = "SELECT 
        a.id as vendaId, 
        '39,90' as valor,
        date(a.data_hora_entrada) as dataCadastro,
        date(a.data_hora_entrada) as dataVenda,
        b.nome as nome,
        'F' as tipo, 
        b.cpf as cpfCnpj, 
        'seminformacao@gmail.com' as email, 
        f.telefone_contato as fone, 
        'rua do centro' as logradouro, 
        '0' as numero, 
        rpad(essen199_emissao_notas.somente_numero(c.cep),8,'0') as cep, 
        '0' as complemento,
        if(c.bairro is null or c.bairro='','sem informação',c.bairro) as bairro,
        c.cidade as cidade,
        c.uf as estado, 
        8233 as tom -- padrão são jose
        
        from essen199_cpfl_faturamento.contratos a
        left join essen199_cpfl_faturamento.clientes b on (b.id = a.id_cliente)
        left join essen199_cpfl_faturamento.contatos f on (f.id_cliente = a.id_cliente)
        left join essen199_cpfl_faturamento.enderecos c on (c.id_cliente = a.id_cliente)
        left join essen199_emissao_notas.notas_cpfl g on (a.id = g.contrato)
        left join essen199_emissao_notas.notas h on (a.id = h.venda)
        
        where
        (a.venda_cancelada = 0)-- retira clientes cancelados
        and c.cep <>'00000000'
        and ({$tempo})-- retira os clientes com notas geradas
        limit {$quantidade}";

    
    
    $result = Database::getResultFromQuaryNotas($sql);
    
    
    if($result->num_rows ===0){
        
        return null;
    }else{
       
        return $result;    
    }
}

// relação de notas a emitir Rede Celesc
public static function getResultSetFromSelectRedeAssistMassaNotasCelesc($quantidade,$tempo_descanso){

    if($quantidade >100){// limitador de 100 notas por vez
        $quantidade =100;
    }

    if($tempo_descanso == 1){// nunca gerado
        $tempo = "g.contrato is null";   
    }elseif ($tempo_descanso == 2) {
        $tempo = "DATEDIFF(current_timestamp(), g.dataEntrada) >= 30";  
    }elseif($tempo_descanso == 3){
        $tempo = "DATEDIFF(current_timestamp(), g.dataEntrada) >= 60";     
    }elseif($tempo_descanso == 4){
        $tempo = "DATEDIFF(current_timestamp(), g.dataEntrada) >= 90";  
    }
        
    $sql = "SELECT 
    a.id as vendaId, 
    '39,90' as valor,
    date(a.data_hora_entrada) as dataCadastro,
    date(a.data_hora_entrada) as dataVenda,
    b.nome as nome,
    'F' as tipo, 
    b.cpf as cpfCnpj, 
    'seminformacao@gmail.com' as email, 
    f.telefone_contato as fone, 
    'rua do centro' as logradouro, 
    '0' as numero,--  
    if(c.cep ='00000000','88110401',rpad(wwcrmr_emissao_notas_rede.somente_numero(c.cep),8,'0')) as cep, 
    '0' as complemento,
    if(c.bairro is null or c.bairro='','sem informação',c.bairro) as bairro,
    c.cidade as cidade,
    c.uf as estado, 
    8233 as tom -- padrão são jose
    
    from wwcrmr_redeassist_celesc.contratos a
    left join wwcrmr_redeassist_celesc.clientes b on (b.id = a.id_cliente)
    left join wwcrmr_redeassist_celesc.contatos f on (f.id_cliente = a.id_cliente)
    left join wwcrmr_redeassist_celesc.enderecos c on (c.id_cliente = a.id_cliente)
    left join wwcrmr_emissao_notas_rede.notas_celesc g on (a.id = g.contrato)
   
    
    where
    (a.venda_cancelada = 0)-- retira clientes cancelados
    
    and ({$tempo})-- retira os clientes com notas geradas
    limit {$quantidade}";

    

    $result = Database::getResultFromQuaryCelesc($sql);
   
    
    if($result->num_rows ===0){
        
        return null;
    }else{
       
        return $result;    
    }
}

public static function InsertNotasEmitidasCpfl($dados_cadastro){  
    
        
    $sql = "INSERT INTO `essen199_emissao_notas`.`notas_cpfl`
    (`id_cliente`,
    `contrato`,
    `num_nota_fiscal`,
    `link`,
    `codVerificador`,
    `tipo`,
    `dataEntrada`)
    VALUES
    (essen199_emissao_notas.consulta_id_cliente_com_id_contrato({$dados_cadastro['contrato']}),
    {$dados_cadastro['contrato']},
    {$dados_cadastro['numero_nota']},
    '{$dados_cadastro['link']}',
    '{$dados_cadastro['codVerificador']}',
    'F',
    current_timestamp())";

        
    
    $result = Database::executeSQlNotas($sql);
    return $result;
}

public static function InsertNotasEmitidasCelesc($dados_cadastro){  
    
        
    $sql = "INSERT INTO `wwcrmr_emissao_notas_rede`.`notas_celesc`
    (`id_cliente`,
    `contrato`,
    `num_nota_fiscal`,
    `link`,
    `codVerificador`,
    `tipo`,
    `dataEntrada`)
    VALUES
    (wwcrmr_emissao_notas_rede.consulta_id_cliente_com_id_contrato({$dados_cadastro['contrato']}),
    {$dados_cadastro['contrato']},
    {$dados_cadastro['numero_nota']},
    '{$dados_cadastro['link']}',
    '{$dados_cadastro['codVerificador']}',
    'F',
    current_timestamp())";

        
    
    $result = Database::executeSQl($sql);
    return $result;
    
}



// EMPRESA ------------------------------------------------TUDOCARD ------------------------------------------


// relação de notas a emitir Rede Celesc
public static function getResultSetFromSelectTudocardMassaNotasCelesc($quantidade,$tempo_descanso){
 echo("entrou aqui");
    if($quantidade >100){// limitador de 100 notas por vez
        $quantidade =100;
    }

    if($tempo_descanso == 1){// nunca gerado
        $tempo = "g.contrato is null";   
    }elseif ($tempo_descanso == 2) {
        $tempo = "DATEDIFF(current_timestamp(), g.dataEntrada) >= 30";  
    }elseif($tempo_descanso == 3){
        $tempo = "DATEDIFF(current_timestamp(), g.dataEntrada) >= 60";     
    }elseif($tempo_descanso == 4){
        $tempo = "DATEDIFF(current_timestamp(), g.dataEntrada) >= 90";  
    }
        
    $sql = "SELECT 
    a.id as vendaId, 
    '39,90' as valor,
    date(a.data_hora_entrada) as dataCadastro,
    date(a.data_hora_entrada) as dataVenda,
    b.nome as nome,
    'F' as tipo, 
    b.cpf as cpfCnpj, 
    'seminformacao@gmail.com' as email, 
    f.telefone_contato as fone, 
    'rua do centro' as logradouro, 
    '0' as numero,--  

    if(CAST(c.cep AS UNSIGNED) < 1,'88110401',rpad(tudoca26_emissao_notas.somente_numero(c.cep),8,'0')) as cep, 
    '0' as complemento,
    if(c.bairro is null or c.bairro='','sem informação',c.bairro) as bairro,
    c.cidade as cidade,
    c.uf as estado, 
    8233 as tom -- padrão são jose
    
    from wwagen_celesc_faturamento.contratos a
    left join wwagen_celesc_faturamento.clientes b on (b.id = a.id_cliente)
    left join wwagen_celesc_faturamento.contatos f on (f.id_cliente = a.id_cliente)
    left join wwagen_celesc_faturamento.enderecos c on (c.id_cliente = a.id_cliente)
    left join tudoca26_emissao_notas.notas_celesc g on (a.id = g.contrato)
   
  
    where
    (a.venda_cancelada = 0)-- retira clientes cancelados
    and (b.cpf is not null) -- retira vendas sem cpf
    and ({$tempo})-- retira os clientes com notas geradas
    and c.cep <>'00000000'
    limit 40";

    

    $result = Database::getResultFromQuaryTudoCardCelesc($sql);
   
    
    if($result->num_rows ===0){
        
        return null;
    }else{
       
        return $result;    
    }
}

public static function InsertNotasEmitidasTudocardCelesc($dados_cadastro){  
    
        
    $sql = "INSERT INTO `tudoca26_emissao_notas`.`notas_celesc`
    (`id_cliente`,
    `contrato`,
    `num_nota_fiscal`,
    `link`,
    `codVerificador`,
    `tipo`,
    `dataEntrada`)
    VALUES
    (tudoca26_emissao_notas.consulta_id_cliente_com_id_contrato({$dados_cadastro['contrato']}),
    {$dados_cadastro['contrato']},
    {$dados_cadastro['numero_nota']},
    '{$dados_cadastro['link']}',
    '{$dados_cadastro['codVerificador']}',
    'F',
    current_timestamp())";

        
    
    $result = Database::executeSQLTudocard($sql);
    return $result;
    
}




// EMPRESA ------------------------------------------------SANTAASSIST ------------------------------------------

// relação de notas a emitir Santa Celesc
public static function getResultSetFromSelectSantaAssistMassaNotasCelesc($quantidade,$tempo_descanso){

    
    if($quantidade >100){// limitador de 100 notas por vez
        $quantidade =100;
    }

    if($tempo_descanso == 1){// nunca gerado
        $tempo = "g.contrato is null";   
    }elseif ($tempo_descanso == 2) {
        $tempo = "DATEDIFF(current_timestamp(), g.dataEntrada) >= 30";  
    }elseif($tempo_descanso == 3){
        $tempo = "DATEDIFF(current_timestamp(), g.dataEntrada) >= 60";     
    }elseif($tempo_descanso == 4){
        $tempo = "DATEDIFF(current_timestamp(), g.dataEntrada) >= 90";  
    }
        
    $sql = "SELECT 
    a.id as vendaId, 
    '39,90' as valor,
    date(a.data_hora_entrada) as dataCadastro,
    date(a.data_hora_entrada) as dataVenda,
    b.nome as nome,
    'F' as tipo, 
    b.cpf as cpfCnpj, 
    'seminformacao@gmail.com' as email, 
    f.telefone_contato as fone, 
    'rua do centro' as logradouro, 
    '0' as numero,--  

    if(CAST(c.cep AS UNSIGNED) < 1,'88110401',rpad(wwcrmr_emissao_notas_santa.somente_numero(c.cep),8,'0')) as cep, 
    '0' as complemento,
    if(c.bairro is null or c.bairro='','sem informação',c.bairro) as bairro,
    c.cidade as cidade,
    c.uf as estado, 
    8233 as tom -- padrão são jose
    
    from wwcrmr_santaassist_celesc.contratos a
    left join wwcrmr_santaassist_celesc.clientes b on (b.id = a.id_cliente)
    left join wwcrmr_santaassist_celesc.contatos f on (f.id_cliente = a.id_cliente)
    left join wwcrmr_santaassist_celesc.enderecos c on (c.id_cliente = a.id_cliente)
    left join wwcrmr_emissao_notas_santa.notas_celesc g on (a.id = g.contrato)
   
  
    where
    (a.venda_cancelada = 0)-- retira clientes cancelados
    and ({$tempo})-- retira os clientes com notas geradas
    limit {$quantidade}";

    

    $result = Database::getResultFromQuarySantaAssistCelesc($sql);
   
    
    if($result->num_rows ===0){
        
        return null;
    }else{
       
        return $result;    
    }
}

public static function InsertNotasEmitidasSantaAssistCelesc($dados_cadastro){  
    
        
    $sql = "INSERT INTO `wwcrmr_emissao_notas_santa`.`notas_celesc`
    (`id_cliente`,
    `contrato`,
    `num_nota_fiscal`,
    `link`,
    `codVerificador`,
    `tipo`,
    `dataEntrada`)
    VALUES
    (wwcrmr_emissao_notas_santa.consulta_id_cliente_com_id_contrato({$dados_cadastro['contrato']}),
    {$dados_cadastro['contrato']},
    {$dados_cadastro['numero_nota']},
    '{$dados_cadastro['link']}',
    '{$dados_cadastro['codVerificador']}',
    'F',
    current_timestamp())";

        
    
    $result = Database::executeSQl($sql);
    return $result;
    
}


// Pegar total de vendas pendentes de aprovação da auditoria
public static function getOneTotalVendasPentendesAprovacaoAuditoria(){
    
    $class = get_called_class(); // retorna a class que foi chamada
    
    $result = static::getResultSetFromSelectRedeAssistTotalVendasPendentesAuditoria();
   
    
    if($result == null){
       
        return $result;    
    }
    
    while($listaVendasPendentesAprovacao[] = mysqli_fetch_assoc($result)){
       
        
    }
    
    return $listaVendasPendentesAprovacao;
}

public static function getResultSetFromSelectRedeAssistTotalVendasPendentesAuditoria(){
    
            
    $sql = "SELECT COUNT(a.id) AS vendas_pendentes_auditoria
            FROM wwagen_celesc_faturamento.clientes a
            LEFT JOIN wwagen_celesc_faturamento.vendas_aprovadas_para_envio_gravacoes va
            ON va.id_cliente = a.id
            LEFT JOIN wwagen_celesc_faturamento.cancelamentos c
            ON c.id_cliente = a.id
            LEFT JOIN wwagen_celesc_faturamento.cancelamento_definitivo cd
            ON cd.id_cliente = a.id
            WHERE va.id IS NULL -- Vendas não aprovadas
            AND c.id IS NULL -- Vendas não canceladas
            AND cd.id IS NULL; -- Vendas sem cancelamento definitivo
            ";

    
    
    $result = Database::getResultFromQuaryTudoCardCelesc($sql);
    
    
    if($result->num_rows ===0){
        
        return null;
    }else{
       
        return $result;    
    }
}

public static function getOneTotalVendasPentendesAprovacaosupervisor(){

    $class = get_called_class(); // retorna a class que foi chamada
    
    $result = static::getResultSetFromSelectRedeAssistTotalVendasPendentessupevisao();
   
    
    if($result == null){
       
        return $result;    
    }
    
    while($listaVendasPendentesAprovacao[] = mysqli_fetch_assoc($result)){
       
        
    }
    
    return $listaVendasPendentesAprovacao;
}

public static function getResultSetFromSelectRedeAssistTotalVendasPendentessupevisao(){

            
    $sql = "SELECT COUNT(a.id) AS vendas_pendentes_supervisao
            FROM wwagen_celesc_faturamento.clientes a
            LEFT JOIN wwagen_celesc_faturamento.cancelamentos c
            ON c.id_cliente = a.id AND c.id_motivo_cancelamento = 11 -- Apenas vendas canceladas
            LEFT JOIN wwagen_celesc_faturamento.cancelamento_definitivo cd
            ON cd.id_cliente = a.id
            WHERE c.id IS NOT NULL -- Somente vendas canceladas
            AND cd.id IS NULL; -- Retira vendas que já foram canceladas definitivamente
            ";

    
    
    $result = Database::getResultFromQuaryTudoCardCelesc($sql);
    
    
    if($result->num_rows ===0){
        
        return null;
    }else{
       
        return $result;    
    }
}
public static function getOneTotalVendasHoje(){

    $class = get_called_class(); // retorna a class que foi chamada
    
    $result = static::getResultSetFromSelectRedeAssistTotalVendasHoje();
   
    
    if($result == null){
       
        return $result;    
    }
    
    while($listaVendasPendentesAprovacao[] = mysqli_fetch_assoc($result)){
       
        
    }
    
    return $listaVendasPendentesAprovacao;
}

public static function getResultSetFromSelectRedeAssistTotalVendasHoje(){

            
    $sql = "SELECT count(id) as vendas_hoje
    FROM wwagen_celesc_faturamento.clientes
   where data_venda = curdate()";

    
    
    $result = Database::getResultFromQuaryTudoCardCelesc($sql);
    
    
    if($result->num_rows ===0){
        
        return null;
    }else{
       
        return $result;    
    }
}

public static function getOneTotalVendasMes(){

    $class = get_called_class(); // retorna a class que foi chamada
    
    $result = static::getResultSetFromSelectRedeAssistTotalVendasmes();
   
    
    if($result == null){
       
        return $result;    
    }
    
    while($listaVendasPendentesAprovacao[] = mysqli_fetch_assoc($result)){
       
        
    }
    
    return $listaVendasPendentesAprovacao;
 }

 public static function getResultSetFromSelectRedeAssistTotalVendasmes(){

            
    $sql = "SELECT count(id) as total_vendas_mes
    FROM wwagen_celesc_faturamento.clientes
   where (month(data_venda) = month(curdate()) and year(data_venda) = year(curdate()))";

    
    
    $result = Database::getResultFromQuaryTudoCardCelesc($sql);
    
    
    if($result->num_rows ===0){
        
        return null;
    }else{
       
        return $result;    
    }
}

public static function getOneMetaMes(){

    $class = get_called_class(); // retorna a class que foi chamada
    
    $result = static::getResultSetFromSelectRedeAssistMetaMes();
   
    
    if($result == null){
       
        return $result;    
    }
    
    while($listaVendasPendentesAprovacao[] = mysqli_fetch_assoc($result)){
       
        
    }
    
    return $listaVendasPendentesAprovacao;
 }

 public static function getResultSetFromSelectRedeAssistMetaMes(){

            
    $sql = "SELECT sum(meta_37) as meta_mes
    FROM wwagen_celesc_faturamento.controle_metas
    where (month(data_entrada) = month(curdate()) and year(data_entrada) = year(curdate()))";

    
    
    $result = Database::getResultFromQuarySantaAssistCelesc($sql);
    
    
    if($result->num_rows ===0){
        
        return null;
    }else{
       
        return $result;    
    }
}

public static function getOneProjMetaMes(){

    $class = get_called_class(); // retorna a class que foi chamada
    
    $result = static::getResultSetFromSelectRedeAssistProjMetaMes();
   
    
    if($result == null){
       
        return $result;    
    }
    
    while($listaVendasPendentesAprovacao[] = mysqli_fetch_assoc($result)){
       
        
    }
    
    return $listaVendasPendentesAprovacao;
}

public static function updateUserSenha($senhaCadastrar, $id)
{
    // para inserir no banco de dados um determinado modelo

    $sql = "UPDATE `wwagen_usuarios`.`users`
SET

`password` = '{$senhaCadastrar}'

WHERE `id` = {$id} ";

    $result = Database::executeSQL($sql);
    return $result;
}

public static function getResultSetFromSelectRedeAssistProjMetaMes(){

            
    $sql = "SELECT 
    (((wwagen_celesc_faturamento.consulta_qtd_vendas_mes()/ wwagen_celesc_faturamento.consulta_dias_trabalhados_mes())*(a.dias_uteis -wwagen_celesc_faturamento.consulta_qtd_feriados_abonos_mes() ))/sum(a.meta_37))*100 as projecao_meta
    
     FROM wwagen_celesc_faturamento.controle_metas a
    where (month(a.data_entrada) = month(curdate()) and year(a.data_entrada) = year(curdate()))";

    
    
    $result = Database::getResultFromQuaryTudoCardCelesc($sql);
    
    
    if($result->num_rows ===0){
        
        return null;
    }else{
       
        return $result;    
    }
}

}