<?php
session_start();

if (!isset($_SESSION['usuario']) && isset($_COOKIE['remember_token'])) {
    $_SESSION['usuario'] = $_COOKIE['remember_token'];
    var_dump($_SESSION['usuario']);
    var_dump($_COOKIE['remember_token']);
}

function requerirLogin() {
    if (!isset($_SESSION['usuario'])) {
        header("Location: index.php");
        exit;
    }
}