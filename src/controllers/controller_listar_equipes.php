<?php

session_start();
requireValidSession(); // validando sessao

$equipes = ModelEquipe::listar();

if ($_SESSION["user"]->cargo == 2 || $_SESSION["user"]->cargo == 4 || $_SESSION["user"]->cargo == 6) {
    loadTemplateView("listar_equipes", [
        "equipes" => $equipes
    ]);
} else {
    loadTemplateView("tela_inicial");
}
