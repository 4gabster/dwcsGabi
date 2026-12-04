<?php
function conectarBD()
{
    $host = 'db';
    $dbname = 'videoxogos';
    $username = 'root';
    $password = 'root';
    $charset = 'utf8mb4';

    $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

    $options = [
        // Lanza excepciones automáticas ante errores SQL
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        // Devuelve los resultados como arrays asociativos por defecto (ej: $usuario['nombre'])
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        // Desactiva la emulación de consultas preparadas para mayor seguridad contra Inyección SQL
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        $pdo = new PDO($dsn, $username, $password, $options);
        return $pdo;
    } catch (\PDOException $e) {
        error_log($e->getMessage());
    }
}


function rexistrarUsuarios($nombre, $apel1, $apel2, $email, $passwordPlana)
{
    session_start();
    $nombre = $nombre ?? trim($nombre) ?? '';
    $apel1 = trim($apel2) ?? '';
    $apel2 = $apel2 ? trim($apel2) : null;
    $email = $email ?? '';
    $passwordPlana = $passwordPlana ?? '';

    if (empty($nombre) || empty($apel1) || empty($email) || empty($passwordPlana)) {
        die("Error: Faltan campos obligatorios por completar.");
    }

    // Tratamiento do contrasinal
    $passwordHash = password_hash($passwordPlana, PASSWORD_DEFAULT);

    $primeiraNombre = mb_substr($nombre, 0, 1);
    $nicUser = mb_strtolower($primeiraNombre . $apel1);

    $sql = "INSERT INTO usuarios (nombre, apellido_1, apellido_2, nic_usuario, correo_electronico, contrasena_hash) 
            VALUES (:nombre, :apellido_1, :apellido_2, :nic_usuario, :correo_electronico, :contrasena_hash)";

    try {
        $pdo = conectarBD();
        $stmt = $pdo->prepare($sql);

        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":apellido_1", $apel1);
        $stmt->bindParam(":apellido_2", $apel2);
        $stmt->bindParam(":nic_usuario", $nicUser);
        $stmt->bindParam(":contrasena_hash", $passwordHash);
        $stmt->bindParam(":correo_electronico", $email);

        $stmt->execute();

        $nuevoId = $pdo->lastInsertId();

        $stmtUsuario = $pdo->prepare("SELECT * FROM usuarios WHERE id = :id");
        $stmtUsuario->bindParam(":id", $nuevoId, PDO::PARAM_INT);
        $stmtUsuario->execute();

        $_SESSION["usuario"] = $stmtUsuario->fetch(PDO::FETCH_OBJ);

        header("Location: index.php");
        exit();
    } catch (\PDOException $e) {
        if ($e->errorInfo[1] == 1062) {
            echo "Error: Ya existe un usuario con ese correo o nic.";
        } else {
            echo "Error al registrar el usuario: " . htmlspecialchars($e->getMessage());
        }
        echo '<p><a href="index.php">Volver al formulario</a></p>';
    }

}

function loginUsuarios($nic, $password, $recordar = false)
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $sql = "SELECT * FROM usuarios WHERE nic_usuario = :nic_usuario";

        try {
            $pdo = conectarBD();
            $stmt = $pdo->prepare($sql);

            $stmt->bindParam(":nic_usuario", $nic);

            $stmt->execute();

            $usuario = $stmt->fetch(PDO::FETCH_OBJ);

            if ($usuario) {
                $passwordHash = $usuario->contrasena_hash;

                if (password_verify($password, $passwordHash)) {
                    unset($passwordPlana);
                    session_regenerate_id();
                    $_SESSION["usuario"] = $usuario;

                    if ($recordar) {
                        crearCookie($usuario);
                    }

                    header("Location: index.php");
                    exit();
                } else {
                    echo "Usuario o contraseña incorrectos.";
                }
            } else {
                echo "Usuario o contraseña incorrectos.";
            }
        } catch (\PDOException $e) {
            echo "ERROR na base de datos: " . $e->getMessage();
        }
    }
}

function crearCookie($usuario)
{
    $token = bin2hex(random_bytes(32));
    $tokenHash = hash('sha256', $token);
    $tempoCookie = time() + (60 * 60 * 24 * 7);
    $tempo = date('Y-m-d H:i:s', time() + (60 * 60 * 24 * 7));
    setcookie("remember_token", $token, $tempoCookie, "/", "", false, true);

    insertToken($usuario->id, $tokenHash, $tempo);
}

function insertToken($idUsuario, $tokenHash, $tempo)
{
    $sql = "insert into tokens_sesion(id_usuario, token_hash, fecha_expiracion) values (?, ?, ?)";

    try {
        $pdo = conectarBD();
        $stmt = $pdo->prepare($sql);

        $stmt->bindParam(1, $idUsuario);
        $stmt->bindParam(2, $tokenHash);
        $stmt->bindParam(3, $tempo);

        $stmt->execute();
    } catch (\PDOException $e) {
        error_log("ERROR na base de datos: " . $e->getMessage());
    }
}

function buscarToken($token)
{
    $tokenHash = hash('sha256', $token);
    $sql = 'select usuarios.id, usuarios.nombre, usuarios.apellido1, usuarios.apellido2, usuarios.nic_usuario, usuario.correo_electronico, tokens_sesion.token_hash, fecha_expiracion 
    from tokens_usuarios 
    inner join usuarios ON tokens_usuarios.id_usuario = usuarios.id
    where token_hash = ? 
    and fecha_expiracion > NOW() 
    and tokens_usuarios.id_usuario = usuarios.id ';

    try {
        $pdo = conectarBD();
        $stmt = $pdo->prepare($sql);

        $stmt->bindParam(1, $tokenHash);
        $stmt->execute();
        $tokenRet = $stmt->fetch(PDO::FETCH_OBJ);

        return $tokenRet;

    } catch (\PDOException $e) {
        error_log("ERROR na base de datos: " . $e->getMessage());
    }
}