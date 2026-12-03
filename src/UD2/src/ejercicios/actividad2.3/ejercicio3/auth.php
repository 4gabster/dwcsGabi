<?php
require_once 'db_connection.php';
session_start();


if (!isset($_SESSION['usuario']) && isset($_COOKIE['remember_token'])) {
    $tokenHash = hash('sha256', $_COOKIE['remember_token']);

    $token_usuario = buscarToken($tokenHash);

    session_regenerate_id();
    
    if ($token_usuario) {
        $_SESSION['usuario'] = $token_usuario;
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