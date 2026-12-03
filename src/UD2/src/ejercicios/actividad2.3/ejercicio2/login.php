<?php
require "db_connection.php";

loginUsuarios();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="styles/stylesLogin.css"></link>    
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
        </form>

        <div class="form-footer">
            <p>
                <form action="index.php" method="POST">
                    <input type="checkbox" name="recordar" id="recordar">
                    <label for="recordar">Recórdame</label>
                </form>
            </p>
            <p>¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
        </div>
    </div>

</body>

</html>