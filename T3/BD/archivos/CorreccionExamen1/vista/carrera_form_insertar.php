<?php

$nombre = trim($_GET["nombre"]) ?? "";
$barrio = trim($_GET["barrio"]) ?? "";
$fecha = trim($_GET["fecha"]) ?? "";
$errores = trim($_GET["errores"]) ?? "";
$errorNombre = trim($_GET["errorNombre"]) ?? "";
$errorBarrio = trim($_GET["errorBarrio"]) ?? "";
$errorFecha = trim($_GET["errorFecha"]) ?? "";

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .error {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <header>
        <h1>Añadir carrera</h1>
    </header>
    <table></table>
    <form action="../controlador/carrera_controlador.php" method="post">
        <big class="error"><?= $errores ?></big>
        <p>
            <label for="nombre">Nombre: </label>
            <input type="text" id="nombre" name="nombre" maxlength="80" value="<?= $nombre ?>" required>
            <span class="error"><?= $errorNombre ?></span>
        </p>
        <p>
            <label for="barrio">Barrio: </label>
            <input type="text" id="barrio" name="barrio" maxlength="40" value="<?= $barrio ?>" required>
            <span class="error"><?= $errorBarrio ?></span>
        </p>
        <p>
            <label for="fecha">Fecha: </label>
            <input type="date" id="fecha" name="fecha" value="<?= $fecha ?>">
            <span class="error"><?= $errorFecha ?></span>
        </p>
        <input type="hidden" id="accion" name="accion" value="insert">
        <button type="submit">Insertar</button>
    </form>
</body>

</html>