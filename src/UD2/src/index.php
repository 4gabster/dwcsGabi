<?php
// Definimos las carpetas raíz permitidas por seguridad
$carpetasRaiz = ['ejemplos', 'ejercicios'];

// Recogemos la ruta solicitada por GET (si existe)
$rutaActual = $_GET['ruta'] ?? '';
$rutaActual = trim($rutaActual, '/');

// Validamos que la ruta empiece por una carpeta permitida y no intente retroceder (..)
$rutaValida = false;
if ($rutaActual !== '' && strpos($rutaActual, '..') === false && is_dir($rutaActual)) {
    foreach ($carpetasRaiz as $raiz) {
        if ($rutaActual === $raiz || strpos($rutaActual, $raiz . '/') === 0) {
            $rutaValida = true;
            break;
        }
    }
}

if ($rutaValida) {
    // 1. Comprobamos si existe algún archivo index (index.php, index.html, etc.) en esta carpeta
    $archivosIndex = array_filter(glob($rutaActual . '/index.*') ?: [], 'is_file');
    if (!empty($archivosIndex)) {
        header('Location: ' . reset($archivosIndex));
        exit;
    }

    // 2. Buscamos subdirectorios y archivos dentro de la carpeta actual
    $subdirectorios = glob($rutaActual . '/*', GLOB_ONLYDIR) ?: [];
    $archivos = array_filter(glob($rutaActual . '/*') ?: [], 'is_file');

    // Si solo hay un subdirectorio y ningún archivo suelto, entramos en él automáticamente
    if (count($subdirectorios) === 1 && empty($archivos)) {
        header('Location: ?ruta=' . urlencode($subdirectorios[0]));
        exit;
    }
} else {
    // Vista principal (raíz)
    $rutaActual = '';
    $ejemplos = is_dir('ejemplos') ? glob('ejemplos/*', GLOB_ONLYDIR) : [];
    $ejercicios = is_dir('ejercicios') ? glob('ejercicios/*', GLOB_ONLYDIR) : [];
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unidad 2: Cookies, sesión e seguridade</title>
    <link rel="stylesheet" href="assets/global.css">
</head>

<body>
    <header>
        <h1>Unidad 2: Cookies, sesión e seguridade</h1>
    </header>
    <main>
        <?php if ($rutaValida): ?>
            <!-- VISTA DE EXPLORACIÓN DE SUBDIRECTORIOS Y ARCHIVOS -->
            <section>
                <?php
                $rutaPadre = dirname($rutaActual);
                $enlaceVolver = ($rutaPadre === '.' || !in_array(explode('/', $rutaPadre)[0], $carpetasRaiz))
                    ? '?'
                    : '?ruta=' . urlencode($rutaPadre);
                ?>
                <p><a href="<?= $enlaceVolver ?>">&larr; Volver atrás</a></p>
                <h2>Contenido de: 📁<?= htmlspecialchars($rutaActual) ?></h2>

                <?php if (!empty($subdirectorios) || !empty($archivos)): ?>
                    <ul>
                        <?php foreach ($subdirectorios as $sub): ?>
                            <li>
                                <a href="?ruta=<?= urlencode($sub) ?>">
                                    📁 <?= htmlspecialchars(basename($sub)) ?>/
                                </a>
                            </li>
                        <?php endforeach; ?>

                        <?php foreach ($archivos as $archivo): ?>
                            <li>
                                <a href="<?= htmlspecialchars($archivo) ?>">
                                    📄 <?= htmlspecialchars(basename($archivo)) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p>Esta carpeta está vacía.</p>
                <?php endif; ?>
            </section>

        <?php else: ?>
            <!-- VISTA PRINCIPAL -->
            <section>
                <p>Bienvenido a la página principal de la Unidad 1: Introducción a PHP. Aquí encontrarás los ejemplos y ejercicios realizados en clase.</p>
                <p>Los ejercicios están publicados en el <a href="https://centros.edu.xunta.gal/iescotarelovilagarcia/aulavirtual/course/section.php?id=21857" target="_blank">aula virtual</a>.</p>
                <p>Consulta el <a href="https://www.php.net/manual/es/" target="_blank">manual oficial de PHP</a> para más información.</p>
            </section>

            <?php if (!empty($ejemplos)): ?>
                <section>
                    <h2>Ejemplos</h2>
                    <ul>
                        <?php foreach ($ejemplos as $ejemplo): ?>
                            <li>
                                <a href="?ruta=<?= urlencode($ejemplo) ?>">
                                    <?= htmlspecialchars(basename($ejemplo)) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            <?php endif; ?>

            <?php if (!empty($ejercicios)): ?>
                <section>
                    <h2>Ejercicios</h2>
                    <ul>
                        <?php foreach ($ejercicios as $carpeta): ?>
                            <li>
                                <a href="?ruta=<?= urlencode($carpeta) ?>">
                                    <?= htmlspecialchars(basename($carpeta)) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            <?php endif; ?>
        <?php endif; ?>
    </main>
    <footer>
        <p>&copy; 2026 Unidad 2: Cookies, sesión e seguridade</p>
    </footer>
</body>
</html>