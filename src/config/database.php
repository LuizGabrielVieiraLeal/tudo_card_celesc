<?php 

class Database{
    public static function execute($sql) {
        $conn = self::getConnectionCelesc();
        $result = $conn->query($sql);
    
        if (!$result) {
            $erro = mysqli_error($conn);
            $conn->close();
            throw new Exception("Erro na query: $erro");
        }
    
        return $result; // ← Mantém a conexão aberta enquanto você usa o resultado
    }

    public static function count($table, $where) {
        $sql = "SELECT COUNT(*) AS total FROM $table WHERE $where;";
        $result = self::execute($sql);

        if ($result instanceof mysqli_result) {
            $row = $result->fetch_assoc();
            return $row['total']; // Se o total for 0, retorna true (não existe)
        }

        return null;
    }

    public static function list($table) {
        $sql = "SELECT * FROM $table;";
        $result = self::execute($sql);

        if ($result instanceof mysqli_result) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }

        return null;
    }

    public static function findById($table, $id) {
        $id = str_replace("'", "\\'", $id); // protege aspas simples se vierem no ID
        $sql = "SELECT * FROM $table WHERE id = '$id' LIMIT 1;";
        $result = self::execute($sql);

        if ($result instanceof mysqli_result) {
            $row = $result->fetch_assoc();
            return $row;
        }

        return null;
    }

    public static function findByField($table, $campo, $valor) {
        // Protege aspas simples no valor
        $valor = str_replace("'", "\\'", $valor);
        $campo = str_replace("'", "", $campo); // Remove aspas do nome do campo por segurança
        
        // Monta a query SQL
        $sql = "SELECT * FROM $table WHERE $campo = '$valor' LIMIT 1;";
        
        $result = self::execute($sql);
    
        if ($result instanceof mysqli_result) {
            $row = $result->fetch_assoc();
            return $row;
        }
    
        return null;
    }

    public static function create($table, $dados) {
        $colunas = implode(", ", array_keys($dados));
    
        // Adiciona aspas simples aos valores, escapando aspas internas
        $valores = array_map(function ($valor) {
            return "'" . str_replace("'", "\\'", $valor) . "'";
        }, array_values($dados));
        
        $valores = implode(", ", $valores);

        $sql = "INSERT INTO `wwagen_celesc_faturamento`.`$table` ($colunas) VALUES ($valores);";
    
        // Executa a query
        $result = self::execute($sql);
    
        if (!$result) {
            $erro = mysqli_error($conn);
            throw new Exception("Erro ao inserir: $erro");
        }
    
        return $result;
    }

    public static function update($table, $id, $dados) {
        // Monta os pares coluna='valor'
        $set = [];
        foreach ($dados as $coluna => $valor) {
            // Escapa aspas simples internas
            $valor = str_replace("'", "\\'", $valor);
            $set[] = "$coluna = '$valor'";
        }
    
        $setString = implode(", ", $set);
    
        $sql = "UPDATE $table SET $setString WHERE id = '$id';";
    
        // Executa a query
        $result = self::execute($sql);
    
        if (!$result) {
            $erro = mysqli_error($conn);
            throw new Exception("Erro ao atualizar: $erro");
        }
    
        return $result;
    }

    public static function updatePassword($id, $newPass) {
        $sql = "UPDATE `wwagen_usuarios`.`users` SET `password` = '$newPass' WHERE `id` = '$id';";
    
        // Executa a query
        $result = self::execute($sql);
    
        if (!$result) {
            $erro = mysqli_error($conn);
            throw new Exception("Erro ao atualizar: $erro");
        }
    
        return $result;
    }

    // metodo que retorna uma conexao padrão
    public static function getConnection(){
        // pegando o caminho da pasta env   
        $envPath = realpath(dirname(__FILE__) . "/../env.ini");
        $env = parse_ini_file($envPath);
        $conn = new mysqli($env["host"],$env["username"],$env["password"],$env["database"]);

        // verificando se deu erro
        if($conn->connect_error){// se tiver setado faça
            die("Erro : " . $conn->connect_error);

        }
        return $conn;
    }

    // metodo que retorna uma conexao banco celesc
    public static function getConnectionCelesc(){
        // pegando o caminho da pasta env   
        $envPath = realpath(dirname(__FILE__) . "/../env.ini");
        $env = parse_ini_file($envPath);
        $conn = new mysqli($env["host"],$env["username"],$env["password"],$env["databaseCelesc"]);

        // verificando se deu erro
        if($conn->connect_error){// se tiver setado faça
            die("Erro : " . $conn->connect_error);

        }
        return $conn;
    }


    public static function getResultFromQuary($sql){
        // executa qualquer sql enviado// avalio como perigoso
        $conn= self:: getConnection();
        $result = $conn->query($sql);
        $conn->close();
        return $result;

    }

    public static function getResultFromQuaryCelesc($sql){
        // executa qualquer sql enviado// avalio como perigoso
        $conn= self:: getConnectionCelesc();
        $result = $conn->query($sql);
        if(!mysqli_query($conn,$sql)){// se der erro lance o erro
            
            $erro = mysqli_error($conn);
            return $erro; 
         }
        $conn->close();

        return $result;

    }

    // insert no banco celesc
    public static function InsertCelescCancelamentos($dados,$sql2){
        $sql = "INSERT INTO `wwcrmr_santaassist_celesc`.`cancelamentos`
            (`id_cliente`,
            `id_motivo_cancelamento`,
            `descricao`,
            `data_cancelamento`,
            `data_hora_cancelamento`,
            `id_responsavel_cancelamento`)
        VALUES
        (?,?,?,curdate(),current_timestamp(),?)";


        // executa qualquer sql enviado// avalio como perigoso
        $conn= self:: getConnectionCelesc();
        $stmt = $conn->prepare($sql);
        $parametros = [
            $dados["id_cliente"],
            $dados["id_motivo_cancelamento"],
            $dados["descricao"],
            $dados["id_responsavel_cancelamento"]
            
            
        ];
        // s de string das colunas nome, data, email, site
        // i de int de filhos
        // d decimal de salario
        $stmt->bind_param("iisi",...$parametros);
        if($stmt->execute()){
            unset($dados);

        }

        $conn->close();
        return $stmt;

    }

    
    public static function executeSQL($sql){
         $conn = self::getConnectionCelesc();
        
        if(!mysqli_query($conn,$sql)){// se der erro lance o erro
         
           $erro = mysqli_error($conn);
           return $erro; 
        }
        $id = $conn->insert_id;// pegando o id inserido
         $conn->close();
         return $id;



    }

    
    // notas ---------------------------------------------------------------------------------------
    public static function getConnectionNotas(){
        // pegando o caminho da pasta env   
       
        $envPath = realpath(dirname(__FILE__) . "/../env.ini");
        $env = parse_ini_file($envPath);
        
        $conn = new mysqli($env["host_notas"],$env["username_notas"],$env["password_notas"],$env["database_notas"]);

        // verificando se deu erro
        if($conn->connect_error){// se tiver setado faça
            die("Erro : " . $conn->connect_error);

        }
        return $conn;
    }

    public static function getResultFromQuaryNotas($sql){
        // executa qualquer sql enviado// avalio como perigoso
        
        $conn= self:: getConnectionNotas();

        $result = $conn->query($sql);
        if(!mysqli_query($conn,$sql)){// se der erro lance o erro
            
            $erro = mysqli_error($conn);
            return $erro; 
         }
        $conn->close();

        return $result;

    }
// banco new web
    public static function executeSQlNotas($sql){
        $conn = self::getConnectionNotas();
       
       if(!mysqli_query($conn,$sql)){// se der erro lance o erro
        
          $erro = mysqli_error($conn);
          return $erro; 
       }
       $id = $conn->insert_id;// pegando o id inserido
        $conn->close();
        return $id;



   }

   // EMPRESA ------------------------------------------------------TUDOCARD -----------------------------------------

   public static function getResultFromQuaryTudoCardCelesc($sql){
    
    // executa qualquer sql enviado// avalio como perigoso
    $conn= self:: getConnectionTudocardCelesc();
    
    $result = $conn->query($sql);
    if(!mysqli_query($conn,$sql)){// se der erro lance o erro
        
        $erro = mysqli_error($conn);
        return $erro; 
     }
    $conn->close();

    return $result;

}

// metodo que retorna uma conexao banco celesc
public static function getConnectionTudocardCelesc(){
    // pegando o caminho da pasta env   
    $envPath = realpath(dirname(__FILE__) . "/../env.ini");
    $env = parse_ini_file($envPath);
    $conn = new mysqli($env["host"],$env["username"],$env["password"],$env["databaseCelesc"]);

    // verificando se deu erro
    if($conn->connect_error){// se tiver setado faça
        die("Erro : " . $conn->connect_error);

    }
    return $conn;
}

public static function executeSQLTudocard($sql){
    $conn = self::getConnectionTudocardCelesc();
   
   if(!mysqli_query($conn,$sql)){// se der erro lance o erro
    
      $erro = mysqli_error($conn);
      return $erro; 
   }
   $id = $conn->insert_id;// pegando o id inserido
    $conn->close();
    return $id;



}


// EMPRESA ------------------------------------------------------SANTAASIST -----------------------------------------

public static function getResultFromQuarySantaAssistCelesc($sql){
    // executa qualquer sql enviado// avalio como perigoso
    $conn= self:: getConnection();
    $result = $conn->query($sql);
    if(!mysqli_query($conn,$sql)){// se der erro lance o erro
        
        $erro = mysqli_error($conn);
        return $erro; 
     }
    $conn->close();

    return $result;

}

}


?>