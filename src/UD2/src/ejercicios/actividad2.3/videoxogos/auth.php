<?php
session_start();

if (!isset($_SESSION['usuario']) && isset($_COOKIE['remember_token'])) {
    $_SESSION['usuario'] = $_COOKIE['remember_token'];
}
if (isset($_SESSION['usuario'])) {
    $usuario = $_SESSION['usuario'];
}

function requerirLogin() {
    if (!isset($_SESSION['usuario'])) {
        header("Location: index.php");
        exit;
    }
}