<?php

require_once '../controlador/equipo_controlador.php';

if (!isset($_GET["codigo"]) || empty($_GET["codigo"])) {
    $http = "Location: ../vista/vista_carreras.php";
    header($http);
} else {
    $codigo = strip_tags(trim($_GET["codigo"]));
}

$equipo = listarEquipoId($codigo);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Carrera</title>
    <style>
        .error {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <header>
        <h1>Eliminar equipo</h1>
    </header>

    <h3>Datos del equipo</h3>
    <table border="1">
        <tr>
            <th>Piloto</th>
            <th>Copiloto</th>
            <th>Lema</th>
        </tr>
        <tr>
            <?php

            echo "<td>".$equipo['piloto']."</td>";
            echo "<td>".$equipo['copiloto']."</td>";
            echo "<td>".$equipo['lema']."</td>";

            ?>
        </tr>
    </table>

    <p>¿Desea eliminar la carrera?</p>

    <form action="../controlador/equipo_controlador.php" method="post">
        <input type="hidden" id="codigo" name="codigo" value=<?= $codigo ?>>
        <input type="hidden" id="accion" name="accion" value="delete">
        <button type="submit">Eliminar</button>
    </form>
</body>

</html>
