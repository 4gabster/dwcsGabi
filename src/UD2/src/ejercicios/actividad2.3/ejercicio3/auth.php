<?php
session_start();
require_once 'db_connection.php';

if (!isset($_SESSION['usuario']) && isset($_COOKIE['remember_token'])) {
    $token =  $_COOKIE['remember_token'];

    $token_usuario = buscarToken($token);

    var_dump($token_usuario . "hola");
    echo "hola";
    if ($token_usuario) {
        session_regenerate_id(true);
        $_SESSION['usuario'] = $token_usuario;
    }
    else {
        setcookie("remember_token", "", time() - 3600, "/", "", false, true);
    }
}

if (isset($_SESSION['usuario'])) {
    $usuario = $_SESSION['usuario'];
}

function requerirLogin()
{
    if (!isset($_SESSION['usuario'])) {
        header("Location: index.php");
        exit;
    }
}