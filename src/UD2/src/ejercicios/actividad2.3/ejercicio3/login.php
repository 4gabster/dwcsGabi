<?php
require "db_connection.php";
require_once 'auth.php';

if (isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit();
}

if (isset( $_POST['nic']) && isset($_POST['password'])) {
    $nic = trim(htmlspecialchars($_POST['nic']));
    $password = trim($_POST['password']);
    $recordar = isset($_POST['recordar']);
    loginUsuarios($nic, $password, $recordar);
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="styles/stylesLogin.css">
    </link>
</head>

<body>
    <div class="login-card">
        <h2>Iniciar Sesión</h2>
        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="nic">NIC do usuario</label>
                <input type="text" id="nic" name="nic" placeholder="NIC de usuario" required>
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-submit">Entrar</button>


            <div class="form-footer">
                <p>
                    <input type="checkbox" name="recordar" id="recordar">
                    <label for="recordar">Recórdame</label>
                </p>
            </div>
        </form>
        <p>¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
    </div>

</body>

</html>