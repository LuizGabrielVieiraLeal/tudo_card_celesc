<?php

$contaCargos = 0;

session_start();
requireValidSession(); // validando sessao

$modelId = $_GET["update"];
$message = null;

try{
    if(isset($modelId)){
        $model = ModelEquipe::buscar($modelId);
        if(!isset($model)){
            throw new Exception("O supervisor que deseja não foi encontrado!");
        }

        if(isset($_POST["botao_atualizar"])){
            $name = $_POST["supervisor"];

            if(empty($name)){
                throw new Exception("Dados obrigatórios estão faltando.");
            }

            $result = ModelEquipe::atualizar($modelId, ['supervisor' => $name]);
            if($result){
                $message = ['message' => "Supervisor atualizada com sucesso!"];
                header("Location: controller_listar_equipes.php");
            }else{
                $message = ['message' => "Erro ao atualizar cidade!"];
            }
        }
    }

    if(!isset($modelId) && isset($_POST['botao_cadastrar'])){
        $name = $_POST["supervisor"];

        if(empty($name))
            throw new Exception("Dados obrigatórios estão faltando.");

        if(ModelEquipe::contar("supervisor='$name'") > 0)
            throw new Exception("Supervisor já existente!");

        $result = ModelEquipe::criar(['supervisor' => $name]);

        if($result){
            $message = ['message' => "Supervisor(a) cadastrado(a) com sucesso!"];
            header("Location: controller_listar_equipes.php");
        }else{
            $message = ['message' => "Erro ao cadastrar supervisor(a)!"];
        }
    }
}catch (Exception $e){
    $message = ['error' => $e->getMessage()];
}

loadTemplateView('manager_team', [
    "message" => $message,
    "modelId" => $modelId,
    "model"   => $model??$_POST,
]);