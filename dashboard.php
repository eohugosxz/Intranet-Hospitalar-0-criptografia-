<?php

session_start();

// Verifica se o usuário está logado

if (!isset($_SESSION['usuario_id']) || !isset($_SESSION['cargo'])) {

    header("Location: index.php");

    exit();

}

// Converte o cargo para minúsculas para evitar erros de comparação

$cargo = strtolower($_SESSION['cargo']);

// Redireciona conforme o cargo

switch ($cargo) {

    case 'medico':

        header("Location: dashboards/painel_medico.php");

        break;

    case 'enfermeiro':

        header("Location: dashboards/painel_enfermeiro.php");

        break;

    case 'farmaceutico':

        header("Location: dashboards/painel_farmaceutico.php");

        break;

    case 'biomedico':

        header("Location: dashboards/painel_biomedico.php");

        break;

    case 'diretor':

        header("Location: dashboards/painel_diretor.php");

        break;

    default:

        // se o cargo não for reconhecido, encerra a sessão e volta ao login

        session_destroy();

        header("Location: index.php?erro=cargo_invalido");

        break;

}

exit();

?>