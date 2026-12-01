<?php

if (!isset($_GET["id"]) || empty($_GET["id"])) {
    $http = "Location: ../vista/vista_carreras.php";
    header($http);
} else {
    $id = strip_tags(trim($_GET["id"]));
}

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
        <h1>Eliminar carrera</h1>
    </header>

    <p>¿Desea eliminar la carrera?</p>

    <form action="../controlador/carrera_controlador.php" method="post">
        <input type="hidden" id="id" name="id" value=<?= $id ?>>
        <input type="hidden" id="accion" name="accion" value="delete">
        <button type="submit">Eliminar</button>
    </form>
</body>

</html>