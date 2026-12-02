<?php

if (!isset($_GET["id"]) || empty($_GET["id"])) {
    $http = "Location: ../vista/vista_carreras.php";
    header($http);
} else {
    $id = strip_tags(trim($_GET["id"]));
}

$nombre = strip_tags(trim($_GET["nombre"])) ?? "";
$barrio = strip_tags(trim($_GET["barrio"])) ?? "";
$fecha = strip_tags(trim($_GET["fecha"])) ?? "";
$errores = strip_tags(trim($_GET["errores"])) ?? "";
$errorNombre = strip_tags(trim($_GET["errorNombre"])) ?? "";
$errorBarrio = strip_tags(trim($_GET["errorBarrio"])) ?? "";
$errorFecha = strip_tags(trim($_GET["errorFecha"])) ?? "";

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar Carrera</title>
    <style>
        .error {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <header>
        <h1>Modificar carrera</h1>
    </header>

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
        <input type="hidden" id="id" name="id" value=<?= $id ?>>
        <input type="hidden" id="accion" name="accion" value="update">
        <button type="submit">Modificar</button>
    </form>
</body>

</html>